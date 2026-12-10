<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Exception;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Swiftly\Dependency\Exception\ContainerException;
use Swiftly\Dependency\Tests\Constants;

#[CoversClass(ContainerException::class)]
final class ContainerExceptionTest extends TestCase
{
    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesServiceName(): void
    {
        $exception = ContainerException::missingService('FooBar\\Service');

        self::assertStringContainsString(
            "service 'FooBar\\Service'",
            $exception->getMessage(),
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testMessageIncludesServiceAndTypeName(): void
    {
        $exception = ContainerException::typeConstraint('FooBar\\Service', 'Baz');

        self::assertStringContainsString(
            "service 'FooBar\\Service'",
            $exception->getMessage(),
        );
        self::assertStringContainsString(
            "type 'Baz'",
            $exception->getMessage(),
        );
    }
}
