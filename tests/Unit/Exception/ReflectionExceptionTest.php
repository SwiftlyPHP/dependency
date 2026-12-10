<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Exception;

use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use ReflectionParameter;
use Swiftly\Dependency\Debug;
use Swiftly\Dependency\Exception\ReflectionException;
use Swiftly\Dependency\Tests\Constants;

#[CoversClass(ReflectionException::class)]
#[UsesClass(Debug::class)]
final class ReflectionExceptionTest extends TestCase
{
    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesClassName(): void
    {
        $exception = ReflectionException::missingClass('Sockat');

        self::assertStringContainsString(
            "class 'Sockat'",
            $exception->getMessage(),
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesMethodName(): void
    {
        $exception = ReflectionException::missingMethod(DateTime::class, 'fromage');

        self::assertStringContainsString(
            "method 'DateTime::fromage()'",
            $exception->getMessage(),
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesFunctionName(): void
    {
        $exception = ReflectionException::missingFunction('strwhen');

        self::assertStringContainsString(
            "function 'strwhen()'",
            $exception->getMessage(),
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesFunctionAndParameterName(): void
    {
        $reflectionParameter = new ReflectionParameter(fopen(...), 'context');
        $exception = ReflectionException::unknownType($reflectionParameter);

        self::assertStringContainsString(
            "'\$context' of function 'fopen()'",
            $exception->getMessage(),
        );
    }
}
