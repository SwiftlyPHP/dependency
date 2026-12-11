<?php declare(strict_types=1);
/**
 * Example functions used by Inspector tests.
 *
 * @see \Swiftly\Dependency\Tests\Unit\Inspector\ReflectionInspectorTest
 *
 * @internal
 */

class ExampleClass
{
    public function __construct(PHPUnit\Framework\TestCase $value)
    {
    }

    public function exampleMethod(int $value1, array $value2): void
    {
    }

    public static function exampleStatic(string $value1, bool $value2): void
    {
    }
}

class FakeClass
{
    public function __construct(object $value1, float $value2)
    {
    }
}
