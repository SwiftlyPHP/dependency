<?php declare(strict_types=1);

namespace Swiftly\Dependency;

/**
 * @template T = mixed
 *
 * @extends TypeInterface<T>
 */
interface CompoundConstraintInterface extends TypeInterface
{
    /**
     * Return all members of this union or intersection type.
     *
     * @psalm-mutation-free
     *
     * @return non-empty-list<ConstraintInterface<T>|CompoundConstraintInterface<T>>
     */
    public function getMembers(): array;
}
