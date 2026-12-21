<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Assert;

use Override;
use PHPUnit\Framework\Constraint\Constraint;
use Swiftly\Dependency\CompoundConstraintInterface;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Parameter;

use function assert;
use function basename;
use function sprintf;

final class IsParameter extends Constraint
{
    /**
     * @param non-empty-string $expectedName
     * @param class-string<ConstraintInterface|CompoundConstraintInterface> $expectedConstraint
     * @param non-empty-string $expectedTypeString
     */
    public function __construct(
        private string $expectedName,
        private string $expectedConstraint,
        private string $expectedTypeString,
    ) {
    }

    #[Override]
    public function matches(mixed $other): bool
    {
        assert($other instanceof Parameter);

        if ($this->expectedName !== $other->name) {
            return false;
        }
        if (false === $other->type instanceof $this->expectedConstraint) {
            return false;
        }
        if ($this->expectedTypeString !== (string) $other->type) {
            return false;
        }

        return true;
    }

    #[Override]
    public function toString(): string
    {
        return sprintf(
            'matches expected signature %s $%s <%s>',
            $this->expectedTypeString,
            $this->expectedName,
            basename($this->expectedConstraint),
        );
    }
}
