<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;
use Swiftly\Dependency\Type;

use function is_string;

/**
 * @psalm-immutable
 *
 * @implements ConstraintInterface<string>
 */
final readonly class StringConstraint implements ConstraintInterface
{
    #[Override]
    public function getName(): string
    {
        return Type::TYPE_STRING;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return is_string($value);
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
