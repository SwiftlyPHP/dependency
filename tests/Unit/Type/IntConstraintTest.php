<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\IntConstraint;

#[CoversClass(IntConstraint::class)]
final class IntConstraintTest extends TestCase
{
    private IntConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new IntConstraint();
    }

    public function testCanOutputTypeName(): void
    {
        self::assertSame('int', $this->constraint->getName());
        self::assertSame('int', (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsInt(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy(1));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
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

    public function testIntIsNotComplexType(): void
    {
        self::assertFalse($this->constraint->isClassType());
    }
}
