<?php declare(strict_types=1);

namespace Swiftly\Dependency\Type;

use Override;
use Swiftly\Dependency\CompoundConstraintInterface;
use Swiftly\Dependency\ConstraintInterface;

use function implode;

/**
 * @psalm-immutable
 *
 * @template T
 *
 * @implements CompoundConstraintInterface<T>
 */
final readonly class IntersectionConstraint implements CompoundConstraintInterface
{
    /**
     * @param non-empty-list<ConstraintInterface<T>|CompoundConstraintInterface<T>> $members
     */
    public function __construct(
        private readonly array $members,
    ) {
    }

    #[Override]
    public function getMembers(): array
    {
        return $this->members;
    }

    #[Override]
    public function isSatisfiedBy(mixed $value): bool
    {
        foreach ($this->members as $member) {
            if (false === $member->isSatisfiedBy($value)) {
                return false;
            }
        }

        return true;
    }

    #[Override]
    public function __toString(): string
    {
        $parts = [];

        foreach ($this->members as $member) {
            $parts[] = $member instanceof CompoundConstraintInterface
                ? "({$member})"
                : (string) $member;
        }

        return implode('&', $parts);
    }
}
