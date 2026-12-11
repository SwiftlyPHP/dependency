<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

use ExampleClass;
use FakeClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\ClassConstraint;
use Swiftly\Dependency\Type\FloatConstraint;
use Swiftly\Dependency\Type\ObjectConstraint;

/**
 * Trait used to provide example classes to test reflection.
 */
trait ExampleClassTrait
{
    /**
     * @return array<string,list{class-string,list{string,class-string,string}[]}>
     */
    public static function exampleClassProvider(): array
    {
        return [
            'ExampleClass' => [
                ExampleClass::class,
                [
                    ['value', ClassConstraint::class, TestCase::class],
                ],
            ],
            'FakeClass' => [
                FakeClass::class,
                [
                    ['value1', ObjectConstraint::class, 'object'],
                    ['value2', FloatConstraint::class, 'float'],
                ],
            ],
            'stdClass' => [
                stdClass::class,
                [],
            ],
        ];
    }

    /**
     * @return array<string,class-string|object>
     */
    public static function exampleClassNameOrInstanceProvider(): array
    {
        return [
            'className' => [
                FakeClass::class,
            ],
            'instance' => [
                new FakeClass(new stdClass(), 3.14),
            ],
        ];
    }
}

/* Only needed for testing, do NOT put composer.json autoload */
require_once __DIR__ . '/../fixtures/methods.php';
