<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\ConstraintInterface;

/**
 * @psalm-immutable
 *
 * @template T
 *
 * @implements ConstraintInterface<T>
 */
final readonly class ClassConstraint implements ConstraintInterface
{
    /**
     * @param class-string<T> $className
     */
    public function __construct(
        private readonly string $className,
    ) {
    }

    #[Override]
    public function getName(): string
    {
        return $this->className;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        return $value instanceof $this->className;
    }

    #[Override]
    public function isClassType(): bool
    {
        return true;
    }

    #[Override]
    public function __toString(): string
    {
        return $this->getName();
    }
}
