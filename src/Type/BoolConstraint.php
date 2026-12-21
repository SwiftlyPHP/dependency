<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_bool;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<bool>
 */
final readonly class BoolConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_BOOL;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_bool($value);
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
