<?php declare(strict_types=1);

namespace Swiftly\Dependency\Inspector;

use Closure;
use Override;
use ReflectionClass;
use ReflectionFunction;
use ReflectionFunctionAbstract;
use ReflectionIntersectionType;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionType;
use ReflectionUnionType;
use Swiftly\Dependency\CompoundConstraintInterface;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Exception\ReflectionException;
use Swiftly\Dependency\InspectorInterface;
use Swiftly\Dependency\Parameter;
use Swiftly\Dependency\Type;
use Swiftly\Dependency\Type\ArrayConstraint;
use Swiftly\Dependency\Type\BoolConstraint;
use Swiftly\Dependency\Type\ClassConstraint;
use Swiftly\Dependency\Type\FloatConstraint;
use Swiftly\Dependency\Type\IntConstraint;
use Swiftly\Dependency\Type\IntersectionConstraint;
use Swiftly\Dependency\Type\MixedConstraint;
use Swiftly\Dependency\Type\ObjectConstraint;
use Swiftly\Dependency\Type\StringConstraint;
use Swiftly\Dependency\Type\UnionConstraint;

use function assert;
use function class_exists;
use function get_class;
use function is_object;

/**
 * Determines class/method/function parameters using the PHP reflection API.
 *
 * @api
 */
class ReflectionInspector implements InspectorInterface
{
    #[Override]
    public function inspectClass(string $class): array
    {
        try {
            $reflection = new ReflectionClass($class);
        } catch (\ReflectionException $e) {
            throw ReflectionException::missingClass($class);
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return [];
        }

        return self::inspectFromReflection($constructor);
    }

    #[Override]
    public function inspectMethod(Object|string $class, string $method): array
    {
        try {
            $reflection = new ReflectionMethod($class, $method);
        } catch (\ReflectionException $e) {
            $class = is_object($class)
                ? get_class($class)
                : $class;

            throw class_exists($class)
                ? ReflectionException::missingMethod($class, $method)
                : ReflectionException::missingClass($class);
        }

        return self::inspectFromReflection($reflection);
    }

    #[Override]
    public function inspectFunction(Closure|string $function): array
    {
        try {
            $reflection = new ReflectionFunction($function);
        } catch (\ReflectionException $e) {
            /** @var string $function */
            throw ReflectionException::missingFunction($function);
        }

        return self::inspectFromReflection($reflection);
    }

    /**
     * @throws ReflectionException
     *
     * @return list<Parameter>
     */
    private static function inspectFromReflection(
        ReflectionFunctionAbstract $reflection,
    ): array {
        $parameters = [];

        foreach ($reflection->getParameters() as $parameter) {
            $parameters[] = self::inspectParameter($parameter);
        }

        return $parameters;
    }

    /**
     * @throws ReflectionException
     */
    private static function inspectParameter(ReflectionParameter $parameter): Parameter
    {
        $constraint = $parameter->hasType()
            ? self::constraintFromReflection($parameter, $parameter->getType())
            : new MixedConstraint();

        return new Parameter(
            $parameter->getName(),
            $constraint,
            $parameter->isDefaultValueAvailable(),
            $parameter->allowsNull(),
        );
    }

    /**
     * @throws ReflectionException
     */
    private static function constraintFromReflection(
        ReflectionParameter $parameter,
        ReflectionType $type,
    ): ConstraintInterface|CompoundConstraintInterface {
        if ($type instanceof ReflectionNamedType) {
            return self::mapConstraint($parameter, $type);
        }

        if ($type instanceof ReflectionUnionType) {
            return new UnionConstraint(
                self::mapCompoundConstraint($parameter, $type)
            );
        }

        if ($type instanceof ReflectionIntersectionType) {
            return new IntersectionConstraint(
                self::mapCompoundConstraint($parameter, $type)
            );
        }

        // @codeCoverageIgnoreStart
        throw ReflectionException::unknownType($parameter);
        // @codeCoverageIgnoreEnd
    }

    /**
     * @throws ReflectionException
     */
    private static function mapConstraint(
        ReflectionParameter $parameter,
        ReflectionNamedType $type,
    ): ConstraintInterface {
        if (!$type->isBuiltin()) {
            $typeName = self::mapRelativeType($type->getName(), $parameter);

            return new ClassConstraint($typeName);
        }

        return match ($type->getName()) {
            Type::TYPE_ARRAY => new ArrayConstraint(),
            Type::TYPE_BOOL => new BoolConstraint(),
            Type::TYPE_FLOAT => new FloatConstraint(),
            Type::TYPE_INT => new IntConstraint(),
            Type::TYPE_MIXED => new MixedConstraint(),
            Type::TYPE_OBJECT => new ObjectConstraint(),
            Type::TYPE_STRING => new StringConstraint(),
            default => throw ReflectionException::unknownType($parameter),
        };
    }

    /**
     * @throws ReflectionException
     *
     * @return ($type is ReflectionIntersectionType
     *      ? non-empty-list<ConstraintInterface>
     *      : non-empty-list<ConstraintInterface|CompoundConstraintInterface>)
     */
    private static function mapCompoundConstraint(
        ReflectionParameter $parameter,
        ReflectionUnionType|ReflectionIntersectionType $type,
    ): array {
        $members = [];

        foreach ($type->getTypes() as $type) {
            $members[] = self::constraintFromReflection($parameter, $type);
        }

        return $members;
    }

    /**
     * Only possible on PHP versions < 8.5.
     *
     * @link https://php-changed-behaviors.readthedocs.io/en/latest/behavior/reflection_self.html
     * @link https://php-changed-behaviors.readthedocs.io/en/latest/behavior/reflection_static.html
     *
     * @param 'parent'|'self'|'static'|class-string $typeName
     *
     * @return class-string
     */
    private static function mapRelativeType(
        string $typeName,
        ReflectionParameter $parameter,
    ): string {
        if (Type::isRelativeClassName($typeName)) {
            $declaringClass = $parameter->getDeclaringClass();

            assert(
                null !== $declaringClass,
                "Relative types 'parent', 'self', and 'static' can only be used"
                . ' on class methods.',
            );

            $typeName = $declaringClass->getName();
        }

        return $typeName;
    }
}
