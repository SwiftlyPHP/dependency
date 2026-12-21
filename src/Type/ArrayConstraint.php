<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_array;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<array>
 */
final readonly class ArrayConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_ARRAY;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_array($value);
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
