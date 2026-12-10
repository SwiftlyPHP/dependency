<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\ObjectConstraint;

#[CoversClass(ObjectConstraint::class)]
final class ObjectConstraintTest extends TestCase
{
    private ObjectConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new ObjectConstraint();
    }

    public function testCanOutputTypeName(): void
    {
        self::assertSame('object', $this->constraint->getName());
        self::assertSame('object', (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsObject(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertTrue($this->constraint->isSatisfiedBy($this));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
        self::assertFalse($this->constraint->isSatisfiedBy(1));
        self::assertFalse($this->constraint->isSatisfiedBy(3.14));
        self::assertFalse($this->constraint->isSatisfiedBy('one'));
        self::assertFalse($this->constraint->isSatisfiedBy([]));
        self::assertFalse($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertFalse($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
        self::assertFalse($this->constraint->isSatisfiedBy(true));
        self::assertFalse($this->constraint->isSatisfiedBy(false));
    }

    public function testObjectIsNotComplexType(): void
    {
        self::assertFalse($this->constraint->isClassType());
    }
}
