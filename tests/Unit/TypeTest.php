<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit;

use DateTimeInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function strlen;

#[CoversClass(Type::class)]
final class TypeTest extends TestCase
{
    public function testCanTellIfVariableIsCallableMethod(): void
    {
        self::assertTrue(Type::isMethod([$this, 'testCanTellIfVariableIsClassName']));
        self::assertTrue(Type::isMethod([Type::class, 'isMethod']));

        self::assertFalse(Type::isMethod([new stdClass(), '__invoke']));
        self::assertFalse(Type::isMethod(static fn () => null));
        self::assertFalse(Type::isMethod(strlen(...)));
        self::assertFalse(Type::isMethod(null));
    }

    public function testCanTellIfVariableIsClassName(): void
    {
        self::assertTrue(Type::isClassname(TestCase::class));
        self::assertTrue(Type::isClassname('stdClass'));

        self::assertFalse(Type::isClassname('UnknownClass'));
        self::assertFalse(Type::isClassname(strlen(...)));
        self::assertFalse(Type::isClassname(null));
    }

    public function testCanTellIfVariableIsInterfaceName(): void
    {
        self::assertTrue(Type::isClassname(DateTimeInterface::class));
        self::assertTrue(Type::isClassname(ConstraintInterface::class));
    }
}
