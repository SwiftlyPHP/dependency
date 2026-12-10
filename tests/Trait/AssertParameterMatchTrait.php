<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Trait;

use Swiftly\Dependency\CompoundConstraintInterface;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Parameter;

/**
 * @mixin \PHPUnit\Framework\TestCase
 */
trait AssertParameterMatchTrait
{
    /**
     * @param class-string<CompoundConstraintInterface|ConstraintInterface> $expectedType
     */
    public static function assertParameterMatch(
        string $expectedName,
        string $expectedType,
        string $expectedTypeString,
        Parameter $parameter,
    ): void {
        self::assertSame($expectedName, $parameter->name);
        self::assertInstanceOf($expectedType, $parameter->type);
        self::assertSame($expectedTypeString, (string) $parameter->type);
    }
}
