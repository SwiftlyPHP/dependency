<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

use ExampleClass;
use ReflectionClass;
use Swiftly\Dependency\Type\ArrayConstraint;
use Swiftly\Dependency\Type\BoolConstraint;
use Swiftly\Dependency\Type\IntConstraint;
use Swiftly\Dependency\Type\StringConstraint;

/**
 * Trait used to provide example methods to test reflection.
 */
trait ExampleMethodTrait
{
    /**
     * @return array<string,list{string,string,list{string,class-string,string}[]}>
     */
    public static function exampleClassNameMethodProvider(): array
    {
        return [
            '->exampleMethod()' => [
                ExampleClass::class,
                'exampleMethod',
                [
                    ['value1', IntConstraint::class, 'int'],
                    ['value2', ArrayConstraint::class, 'array'],
                ],
            ],
            '::exampleStatic()' => [
                ExampleClass::class,
                'exampleStatic',
                [
                    ['value1', StringConstraint::class, 'string'],
                    ['value2', BoolConstraint::class, 'bool'],
                ],
            ],
        ];
    }

    /**
     * @return array<string,list{ExampleClass,string,list{string,class-string,string}[]}>
     */
    public static function exampleObjectMethodProvider(): array
    {
        $exampleClass = (new ReflectionClass(ExampleClass::class))->newInstanceWithoutConstructor();

        return [
            '->exampleMethod()' => [
                $exampleClass,
                'exampleMethod',
                [
                    ['value1', IntConstraint::class, 'int'],
                    ['value2', ArrayConstraint::class, 'array'],
                ],
            ],
            '::exampleStatic()' => [
                $exampleClass,
                'exampleStatic',
                [
                    ['value1', StringConstraint::class, 'string'],
                    ['value2', BoolConstraint::class, 'bool'],
                ],
            ],
        ];
    }

    public static function exampleMethodProvider(): iterable
    {
        foreach (self::exampleClassNameMethodProvider() as $methodName => $data) {
            yield "ClassName{$methodName}" => $data;
        }
        foreach (self::exampleObjectMethodProvider() as $methodName => $data) {
            yield "\$object{$methodName}" => $data;
        }
    }
}

/* Only needed for testing, do NOT put composer.json autoload */
require_once __DIR__ . '/../fixtures/methods.php';
