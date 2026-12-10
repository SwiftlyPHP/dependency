<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use DateTimeImmutable;
use DateTimeInterface;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;
use Swiftly\Dependency\Type\ClassConstraint;
use Swiftly\Dependency\Type\IntersectionConstraint;

#[CoversClass(IntersectionConstraint::class)]
#[UsesClass(ClassConstraint::class)]
final class IntersectionConstraintTest extends TestCase
{
    private IntersectionConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new IntersectionConstraint([
            new ClassConstraint(DateTimeInterface::class),
            new ClassConstraint(Stringable::class),
        ]);
    }

    public function testCanOutputTypeString(): void
    {
        self::assertSame('DateTimeInterface&Stringable', (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsIntersection(): void
    {
        $stringableDateTime = self::createStringableDateTimeInterface();

        self::assertTrue($this->constraint->isSatisfiedBy($stringableDateTime));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
        self::assertFalse($this->constraint->isSatisfiedBy(1));
        self::assertFalse($this->constraint->isSatisfiedBy(3.14));
        self::assertFalse($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertFalse($this->constraint->isSatisfiedBy($this));
        self::assertFalse($this->constraint->isSatisfiedBy('one'));
        self::assertFalse($this->constraint->isSatisfiedBy([]));
        self::assertFalse($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertFalse($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
        self::assertFalse($this->constraint->isSatisfiedBy(true));
        self::assertFalse($this->constraint->isSatisfiedBy(false));
    }

    public function testCanGetMembersOfIntersection(): void
    {
        $members = $this->constraint->getMembers();

        self::assertInstanceOf(ClassConstraint::class, $members[0]);
        self::assertSame('DateTimeInterface', (string) $members[0]);
        self::assertInstanceOf(ClassConstraint::class, $members[1]);
        self::assertSame('Stringable', (string) $members[1]);
    }

    private static function createStringableDateTimeInterface(): DateTimeInterface&Stringable
    {
        return new class () extends DateTimeImmutable implements Stringable {
            public function __toString(): string
            {
                return '';
            }
        };
    }
}
