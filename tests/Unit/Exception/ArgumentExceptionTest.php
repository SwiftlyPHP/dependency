<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Exception;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Exception\ArgumentException;
use Swiftly\Dependency\Parameter;
use Swiftly\Dependency\Tests\Constants;

#[CoversClass(ArgumentException::class)]
#[UsesClass(Parameter::class)]
final class ArgumentExceptionTest extends TestCase
{
    private Parameter $parameter;

    #[Override]
    protected function setUp(): void
    {
        $this->parameter = new Parameter(
            'value',
            self::createConfiguredStub(ConstraintInterface::class, [
                '__toString' => 'int|string',
            ]),
            false,
            false,
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesParameterName(): void
    {
        $exception = ArgumentException::noValue($this->parameter);

        self::assertStringContainsString(
            "parameter '\$value'",
            $exception->getMessage(),
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesParameterNameAndExpectedType(): void
    {
        $exception = ArgumentException::invalidType($this->parameter, 3.14);

        self::assertStringContainsString(
            "parameter '\$value'",
            $exception->getMessage(),
        );
        self::assertStringContainsString(
            "expects type 'int|string'",
            $exception->getMessage(),
        );
        self::assertStringContainsString(
            "given type 'float'",
            $exception->getMessage(),
        );
    }
}
