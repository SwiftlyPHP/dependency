<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use DateTimeInterface;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;
use Swiftly\Dependency\Type\ClassConstraint;
use Swiftly\Dependency\Type\IntConstraint;
use Swiftly\Dependency\Type\IntersectionConstraint;
use Swiftly\Dependency\Type\StringConstraint;
use Swiftly\Dependency\Type\UnionConstraint;

#[CoversClass(UnionConstraint::class)]
#[UsesClass(ClassConstraint::class)]
#[UsesClass(IntConstraint::class)]
#[UsesClass(IntersectionConstraint::class)]
#[UsesClass(StringConstraint::class)]
final class UnionConstraintTest extends TestCase
{
    private UnionConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new UnionConstraint([
            new IntConstraint(),
            new StringConstraint(),
        ]);
    }

    public function testCanOutputTypeString(): void
    {
        self::assertSame('int|string', (string) $this->constraint);
    }

    public function testCanOutputTypeStringWithNested(): void
    {
        $constraint = new UnionConstraint([
            new IntConstraint(),
            new StringConstraint(),
            new IntersectionConstraint([
                new ClassConstraint(DateTimeInterface::class),
                new ClassConstraint(Stringable::class),
            ]),
        ]);

        self::assertSame(
            'int|string|(DateTimeInterface&Stringable)',
            (string) $constraint,
        );
    }

    public function testCanDetermineIfVariableIsInUnion(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy(1));
        self::assertTrue($this->constraint->isSatisfiedBy('one'));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
        self::assertFalse($this->constraint->isSatisfiedBy(3.14));
        self::assertFalse($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertFalse($this->constraint->isSatisfiedBy($this));
        self::assertFalse($this->constraint->isSatisfiedBy([]));
        self::assertFalse($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertFalse($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
        self::assertFalse($this->constraint->isSatisfiedBy(true));
        self::assertFalse($this->constraint->isSatisfiedBy(false));
    }

    public function testCanGetMembersOfUnion(): void
    {
        $members = $this->constraint->getMembers();

        self::assertInstanceOf(IntConstraint::class, $members[0]);
        self::assertInstanceOf(StringConstraint::class, $members[1]);
    }
}
