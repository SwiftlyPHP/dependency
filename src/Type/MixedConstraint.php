<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<mixed>
 */
final readonly class MixedConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_MIXED;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return true;
    }

    #[Override]
    public function isClassType(): bool
    {
        return false;
    }

    #[Override]
    public function __toString(): string
    {
        return $this->getName();
    }
}
