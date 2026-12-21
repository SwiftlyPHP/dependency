<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

use Swiftly\Dependency\CompoundConstraintInterface;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Parameter;
use Swiftly\Dependency\Tests\Assert\IsParameter;

/**
 * @mixin \PHPUnit\Framework\TestCase
 */
trait AssertParameterMatchTrait
{
    /**
     * @param non-empty-string $expectedName
     * @param class-string<CompoundConstraintInterface|ConstraintInterface> $expectedType
     * @param non-empty-string $expectedTypeString
     */
    public static function assertParameterMatch(
        string $expectedName,
        string $expectedType,
        string $expectedTypeString,
        Parameter $parameter,
    ): void {
        self::assertThat(
            $parameter,
            new IsParameter($expectedName, $expectedType, $expectedTypeString),
        );
    }
}
