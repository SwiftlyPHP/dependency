<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_int;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<int>
 */
final readonly class IntConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_INT;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_int($value);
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
