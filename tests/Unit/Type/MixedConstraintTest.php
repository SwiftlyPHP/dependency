<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\MixedConstraint;

#[CoversClass(MixedConstraint::class)]
final class MixedConstraintTest extends TestCase
{
    private MixedConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new MixedConstraint();
    }

    public function testCanOutputTypeName(): void
    {
        self::assertSame('mixed', $this->constraint->getName());
        self::assertSame('mixed', (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsMixed(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy(null));
        self::assertTrue($this->constraint->isSatisfiedBy(1));
        self::assertTrue($this->constraint->isSatisfiedBy(3.14));
        self::assertTrue($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertTrue($this->constraint->isSatisfiedBy($this));
        self::assertTrue($this->constraint->isSatisfiedBy('one'));
        self::assertTrue($this->constraint->isSatisfiedBy([]));
        self::assertTrue($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertTrue($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
        self::assertTrue($this->constraint->isSatisfiedBy(true));
        self::assertTrue($this->constraint->isSatisfiedBy(false));
    }

    public function testMixedIsNotComplexType(): void
    {
        self::assertFalse($this->constraint->isClassType());
    }
}
