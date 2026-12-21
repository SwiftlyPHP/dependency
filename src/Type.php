<?php declare(strict_types=1);

namespace Swiftly\Dependency;

use function class_exists;
use function in_array;
use function interface_exists;
use function is_array;
use function is_callable;
use function is_string;

/**
 * Utility class containing static methods used for type inspection.
 *
 * The `TYPE_*` constants here should match the names returned for the built-in
 * types by the {@see \ReflectionNamedType::getName} method.
 *
 * @internal
 * @static
 *
 * @psalm-type callable-method = list{class-string|object, non-empty-string}
 */
abstract readonly class Type
{
    public const string TYPE_ARRAY = 'array';
    public const string TYPE_BOOL = 'bool';
    public const string TYPE_MIXED = 'mixed';
    public const string TYPE_INT = 'int';
    public const string TYPE_FLOAT = 'float';
    public const string TYPE_STRING = 'string';
    public const string TYPE_OBJECT = 'object';

    /**
     * Determine if the subject is a class method callable.
     *
     * @psalm-assert-if-true callable-method $subject
     */
    final public static function isMethod(mixed $subject): bool
    {
        return is_callable($subject) && is_array($subject);
    }

    /**
     * Determine if the subject is a valid class or interface name.
     *
     * @psalm-assert-if-true class-string $subject
     */
    final public static function isClassname(mixed $subject): bool
    {
        return is_string($subject)
            && (class_exists($subject) || interface_exists($subject));
    }

    /**
     * @param 'parent'|'self'|'static'|class-string $subject
     *
     * @psalm-assert-if-false class-string $subject
     */
    final public static function isRelativeClassName(string $subject): bool
    {
        return in_array($subject, ['parent', 'self', 'static'], true);
    }
}
