<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Type;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Swiftly\Dependency\Type\ClassConstraint;

#[CoversClass(ClassConstraint::class)]
final class ClassConstraintTest extends TestCase
{
    /** @var ClassConstraint<TestCase> */
    private ClassConstraint $constraint;

    #[Override]
    protected function setUp(): void
    {
        $this->constraint = new ClassConstraint(TestCase::class);
    }

    public function testCanOutputClassName(): void
    {
        self::assertSame(TestCase::class, $this->constraint->getName());
        self::assertSame(TestCase::class, (string) $this->constraint);
    }

    public function testCanDetermineIfVariableIsInstanceOfClass(): void
    {
        self::assertTrue($this->constraint->isSatisfiedBy($this));

        self::assertFalse($this->constraint->isSatisfiedBy(null));
        self::assertFalse($this->constraint->isSatisfiedBy(1));
        self::assertFalse($this->constraint->isSatisfiedBy(3.14));
        self::assertFalse($this->constraint->isSatisfiedBy(new stdClass()));
        self::assertFalse($this->constraint->isSatisfiedBy('one'));
        self::assertFalse($this->constraint->isSatisfiedBy([]));
        self::assertFalse($this->constraint->isSatisfiedBy([1, 2, 3]));
        self::assertFalse($this->constraint->isSatisfiedBy(['one', 'two', 'three']));
        self::assertFalse($this->constraint->isSatisfiedBy(true));
        self::assertFalse($this->constraint->isSatisfiedBy(false));
    }

    public function testClassIsComplexType(): void
    {
        self::assertTrue($this->constraint->isClassType());
    }
}
