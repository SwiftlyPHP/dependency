<?php declare(strict_types=1);

namespace Swiftly\Dependency;

/**
 * @template T = mixed
 *
 * @extends TypeInterface<T>
 */
interface ConstraintInterface extends TypeInterface
{
    /**
     * Determine whether this constraint is for a class, interface or enum type.
     *
     * @psalm-mutation-free
     *
     * @psalm-assert-if-true class-string $this->getName()
     */
    public function isClassType(): bool;

    /**
     * Return the fully-qualified name of this type.
     *
     * @psalm-mutation-free
     *
     * @return non-empty-string
     */
    public function getName(): string;
}
