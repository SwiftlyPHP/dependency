<?php declare(strict_types=1);

namespace Swiftly\Dependency\Exception;

use RuntimeException;
use Swiftly\Dependency\Parameter;

use function get_debug_type;
use function sprintf;

/**
 * Exception used to identify a problem with the arguments passed to a function.
 *
 * @api
 */
final class ArgumentException extends RuntimeException
{
    public static function invalidType(Parameter $parameter, mixed $value): self
    {
        return new self(sprintf(
            "Invalid value provided for parameter '\$%s'. It expects type '%s'"
            . " but was given type '%s' instead.",
            $parameter->name,
            (string) $parameter->type,
            get_debug_type($value),
        ));
    }

    public static function noValue(Parameter $parameter): self
    {
        return new self(sprintf(
            "Unable to resolve parameter '\$%s'. It expects type '%s' but the"
            . ' container could not find a suitable value.',
            $parameter->name,
            (string) $parameter->type,
        ));
    }
}
