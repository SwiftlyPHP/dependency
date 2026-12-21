<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_object;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<object>
 */
final readonly class ObjectConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_OBJECT;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_object($value);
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
