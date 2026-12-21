<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_float;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<float>
 */
final readonly class FloatConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_FLOAT;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_float($value);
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
