<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests;

use Iterator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type;

#[CoversClass(Type::class)]
final class TypeTest extends TestCase
{
    public function testCanTellIfVariableIsCallableMethod(): void
    {
        self::assertTrue(Type::isMethod([$this, 'testCanTellIfVariableIsObject']));
        self::assertTrue(Type::isMethod([Type::class, 'isMethod']));

        self::assertFalse(Type::isMethod([new stdClass(), '__invoke']));
        self::assertFalse(Type::isMethod(static fn () => null));
        self::assertFalse(Type::isMethod('strlen'));
        self::assertFalse(Type::isMethod(null));
    }

    public function testCanTellIfVariableIsClassName(): void
    {
        self::assertTrue(Type::isClassname(TestCase::class));
        self::assertTrue(Type::isClassname('stdClass'));

        self::assertFalse(Type::isClassname('UnknownClass'));
        self::assertFalse(Type::isClassname('strlen'));
        self::assertFalse(Type::isClassname(null));
    }

    public function testCanTellIfVariableIsInterfaceName(): void
    {
        self::assertTrue(Type::isClassname(Iterator::class));
    }
}
