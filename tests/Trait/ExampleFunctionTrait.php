<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

use Iterator;
use PHPUnit\Framework\TestCase;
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

/**
 * Trait used to provide example functions to test reflection.
 */
trait ExampleFunctionTrait
{
    /**
     * @return array<string, list{string, list{string, class-string, string}[]}>
     */
    public static function exampleFunctionProvider(): array
    {
        return [
            'fn (array)' => [
                'exampleArray',
                [
                    ['value', ArrayConstraint::class, 'array'],
                ],
            ],
            'fn (bool)' => [
                'exampleBool',
                [
                    ['value', BoolConstraint::class, 'bool'],
                ],
            ],
            'fn (mixed)' => [
                'exampleMixed',
                [
                    ['value', MixedConstraint::class, 'mixed'],
                ],
            ],
            'fn (TestCase)' => [
                'exampleClass',
                [
                    ['value', ClassConstraint::class, TestCase::class],
                ],
            ],
            'fn (Iterator)' => [
                'exampleInterface',
                [
                    ['value', ClassConstraint::class, Iterator::class],
                ],
            ],
            'fn (int)' => [
                'exampleInt',
                [
                    ['value', IntConstraint::class, 'int'],
                ],
            ],
            'fn (float)' => [
                'exampleFloat',
                [
                    ['value', FloatConstraint::class, 'float'],
                ],
            ],
            'fn (object)' => [
                'exampleObject',
                [
                    ['value', ObjectConstraint::class, 'object'],
                ],
            ],
            'fn (string)' => [
                'exampleString',
                [
                    ['value', StringConstraint::class, 'string'],
                ],
            ],
            'fn (*)' => [
                'exampleAny',
                [
                    ['value', MixedConstraint::class, 'mixed'],
                ],
            ],
            'fn (int|float)' => [
                'exampleUnion',
                [
                    ['value', UnionConstraint::class, 'int|float'],
                ],
            ],
            'fn (DateTimeInterface&Stringable)' => [
                'exampleIntersection',
                [
                    ['value', IntersectionConstraint::class, 'DateTimeInterface&Stringable'],
                ],
            ],
        ];
    }
}

/* Only needed for testing, do NOT put composer.json autoload */
require_once __DIR__ . '/../fixtures/functions.php';
