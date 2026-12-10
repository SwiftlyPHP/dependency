<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\BoolConstraint;

#[CoversClass(BoolConstraint::class)]
final class BoolConstraintTest extends TestCase
{
    private BoolConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new BoolConstraint();
    }

    public function testCanOutputTypeName(): void
    {
        self::assertSame('bool', $this->constraint->getName());
        self::assertSame('bool', (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsBool(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy(true));
        self::assertTrue($this->constraint->isSatisfiedBy(false));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
        self::assertFalse($this->constraint->isSatisfiedBy(1));
        self::assertFalse($this->constraint->isSatisfiedBy(3.14));
        self::assertFalse($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertFalse($this->constraint->isSatisfiedBy($this));
        self::assertFalse($this->constraint->isSatisfiedBy('one'));
        self::assertFalse($this->constraint->isSatisfiedBy([]));
        self::assertFalse($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertFalse($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
    }

    public function testBoolIsNotComplexType(): void
    {
        self::assertFalse($this->constraint->isClassType());
    }
}
