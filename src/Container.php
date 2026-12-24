<?php declare(strict_types=1);

namespace Swiftly\Dependency;

use ReflectionClass;
use Swiftly\Dependency\Exception\ArgumentException;
use Swiftly\Dependency\Exception\ContainerException;
use Swiftly\Dependency\Exception\ReflectionException;
use Swiftly\Dependency\Inspector\ReflectionInspector;
use WeakReference;

use function array_key_exists;
use function call_user_func_array;
use function is_string;

class Container
{
    /** @var array<class-string,Recipe> */
    private array $recipes = [];

    /** @var array<class-string,class-string> */
    private array $aliases = [];

    /** @var array<string,WeakReference> */
    private array $cache = [];

    public function __construct(
        private readonly InspectorInterface $inspector = new ReflectionInspector(),
    ) {
    }

    /**
     * @template T
     *
     * @param non-empty-string|class-string<T> $service
     *
     * @throws ContainerException
     * @throws ReflectionException
     * @throws ArgumentException
     *
     * @return ($service is class-string ? T : object)
     */
    public function get(string $service): object
    {
        $recipe = $this->getRecipe($service);
        $instance = $this->makeRecipe($service, $recipe);

        return $instance;
    }

    /**
     * @template T
     *
     * @param non-empty-string $service
     * @param Closure():T|class-string<T> $factoryOrClass
     *
     * @return Recipe<T>
     */
    public function set(string $service, callable|string $factoryOrClass): Recipe
    {
        unset($this->cache[$service]);

        return $this->recipes[$service] = new Recipe($service, $factoryOrClass);
    }

    /**
     * @psalm-mutation-free
     * @psalm-assert-if-true $this->get($service)
     *
     * @param non-empty-string|class-string $service
     */
    public function has(string $service): bool
    {
        return isset($this->recipes[$this->aliases[$service] ?? $service]);
    }



    /**
     * @template T
     *
     * @param non-empty-string $tag
     * @param class-string<T>|null $className
     *
     * @throws ContainerException
     * @throws ReflectionException
     * @throws ArgumentException
     *
     * @return ($className is class-string ? list<T> : list<object>)
     */
    public function tagged(string $tag, ?string $className = null): array
    {
        $services = [];

        foreach ($this->recipes as $serviceName => $recipe) {
            if (!$recipe->hasTag($tag)) {
                continue;
            }

            $service = $this->makeRecipe($serviceName, $recipe);

            if (null !== $className) {
                self::assertType($className, $service);
            }

            $services[] = $service;
        }

        return $services;
    }

    /**
     * @template T
     *
     * @param callable():T $callable
     * @param array<string,mixed> $arguments
     *
     * @throws ArgumentException
     * @throws ReflectionException
     *
     * @return T
     */
    public function call(callable $callable, array $arguments = []): mixed
    {
        $parameters = $this->inspector->inspectFunction($callable);
        $arguments = $this->prepareArguments($parameters, $arguments);

        return call_user_func_array($callable, $arguments);
    }

    /**
     * @template T
     *
     * @param non-empty-string|class-string<T> $service
     *
     * @throws ContainerException
     *
     * @return ($service is class-string ? Recipe<T> : Recipe)
     */
    private function getRecipe(string $service): Recipe
    {
        $recipe = $this->recipes[$this->aliases[$service] ?? $service] ?? null;

        if (null == $recipe) {
            throw ContainerException::missingService($service);
        }

        return $recipe;
    }

    /**
     * @template T
     *
     * @param class-string<T> $service
     *
     * @return T|null
     */
    private function getCached(string $service): ?object
    {
        return $this->cache[$service]?->get();
    }

    private function setCache(string $service, object $instance): void
    {
        $this->cache[$service] = WeakReference::create($instance);
    }

    /**
     * @template T
     *
     * @param Recipe<T> $recipe
     *
     * @return T
     */
    private function makeRecipe(string $serviceName, Recipe $recipe): object
    {
        $cached = $this->getCached($serviceName);

        if (null !== $cached) {
            return $cached;
        }

        $factoryOrClass = $recipe->factory;

        $instance = is_string($factoryOrClass)
            ? $this->callConstructor($factoryOrClass, $recipe->arguments)
            : $this->call($factoryOrClass, $recipe->arguments);

        if ($recipe->isSingleton) {
            $this->setCache($serviceName, $instance);
        }

        return $instance;
    }

    /**
     * @template T
     *
     * @param class-string<T> $className
     * @param array<string,mixed> $arguments
     *
     * @return T
     */
    private function callConstructor(
        string $className,
        array $arguments,
    ): object {
        $parameters = $this->inspector->inspectClass($className);
        $arguments = $this->prepareArguments($parameters, $arguments);

        return self::newInstance($className, $arguments);
    }

    /**
     * @param list<Parameter> $parameters
     * @param array<string,mixed> $arguments
     *
     * @throws ArgumentException
     *
     * @return array<string,mixed>
     */
    private function prepareArguments(
        array $parameters,
        array $arguments,
    ): array {
        $resolved = [];

        foreach ($parameters as $parameter) {
            try {
                $resolved[$parameter->name] = $this->prepareArgument(
                    $parameter,
                    $arguments,
                );
            } catch (ArgumentException $e) {
                if ($parameter->hasDefaultValue) {
                    continue;
                }

                throw $e;
            }
        }

        return $resolved;
    }

    /**
     * @template T
     *
     * @param Parameter<T> $parameter
     * @param array<string,mixed> $arguments
     *
     * @throws ArgumentException
     *
     * @return T|null
     */
    private function prepareArgument(
        Parameter $parameter,
        array $arguments,
    ): mixed {
        $parameterName = $parameter->name;

        // Step 1: manually passed args
        if (array_key_exists($parameterName, $arguments)) {
            $argument = $arguments[$parameterName];

            self::assertParameter($parameter, $argument);

            return $argument;
        }

        // Step 2: user defined attributes
        // TODO: Attribute handling

        // Step 3: union/intersection type
        $type = $parameter->type;

        if ($type instanceof CompoundConstraintInterface) {
            $argument = $this->resolveCompound($parameter, $type);

            self::assertParameter($parameter, $argument);

            return $argument;
        }

        // Step 4: atomic types
        if (!$type->isClassType()) {
            if (!$parameter->isNullable) {
                throw ArgumentException::noValue($parameter);
            }

            return null;
        }

        // Step 5: class/interface type
        $argument = $this->resolveType($parameter, $type);

        self::assertParameter($parameter, $argument);

        return $argument;
    }

    /**
     * @template T
     *
     * @param Parameter<T> $parameter
     * @param CompoundConstraintInterface<T> $type
     *
     * @throws ArgumentException
     *
     * @return T|null
     */
    private function resolveCompound(
        Parameter $parameter,
        CompoundConstraintInterface $type,
    ): mixed {
        foreach ($type->getMembers() as $typeMember) {
            if ($typeMember instanceof CompoundConstraintInterface) {
                $resolved = $this->resolveCompound($parameter, $typeMember);
            } else {
                $resolved = $this->resolveType($parameter, $typeMember);
            }

            if ($type->isSatisfiedBy($resolved)) {
                return $resolved;
            }
        }

        return null;
    }

    /**
     * @template T
     *
     * @param Parameter<T> $parameter
     * @param ConstraintInterface<T> $type
     *
     * @throws ArgumentException
     *
     * @return T|null
     */
    private function resolveType(
        Parameter $parameter,
        ConstraintInterface $type,
    ): mixed {
        if (!$type->isClassType()) {
            throw ArgumentException::noValue($parameter);
        }

        $className = $type->getName();

        if (!$this->has($className)) {
            return null;
        }

        return $this->get($className);
    }

    /**
     * @template T
     *
     * @param class-string<T> $className
     * @param array<string,mixed> $arguments
     *
     * @return T
     */
    private static function newInstance(string $className, array $arguments): object
    {
        return (new ReflectionClass($className))->newInstanceArgs($arguments);
    }

    /**
     * @template T
     *
     * @psalm-assert T $service
     *
     * @param class-string<T> $className
     *
     * @throws ContainerException
     */
    private static function assertType(string $className, object $service): void
    {
        if ($service instanceof $className) {
            return;
        }

        throw ContainerException::typeConstraint($service::class, $className);
    }

    /**
     * @template T
     *
     * @psalm-assert T $value
     *
     * @param Parameter<T> $parameter
     *
     * @throws ArgumentException
     */
    private static function assertParameter(Parameter $parameter, mixed $value): void
    {
        if ($parameter->type->isSatisfiedBy($value)) {
            return;
        }

        throw ArgumentException::invalidType($parameter, $value);
    }
}
