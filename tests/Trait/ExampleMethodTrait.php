<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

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
     * @return array<string, list{string, string, list{string, class-string, string}[]}>
     */
    public static function exampleMethodProvider(): array
    {
        return [
            '->exampleMethod()' => [
                'ExampleClass',
                'exampleMethod',
                [
                    ['value1', IntConstraint::class, 'int'],
                    ['value2', ArrayConstraint::class, 'array'],
                ],
            ],
            '::exampleStatic()' => [
                'ExampleClass',
                'exampleStatic',
                [
                    ['value1', StringConstraint::class, 'string'],
                    ['value2', BoolConstraint::class, 'bool'],
                ],
            ],
        ];
    }
}

/* Only needed for testing, do NOT put composer.json autoload */
require_once __DIR__ . '/../fixtures/methods.php';
