<?php declare(strict_types=1);
/**
 * Example functions used by Inspector tests.
 *
 * @see \Swiftly\Dependency\Tests\Unit\Inspector\ReflectionInspectorTest
 *
 * @internal
 */

function exampleArray(array $value): void
{
}

function exampleBool(bool $value): void
{
}

function exampleClass(PHPUnit\Framework\TestCase $value): void
{
}

function exampleInterface(Iterator $value): void
{
}

function exampleInt(int $value): void
{
}

function exampleFloat(float $value): void
{
}

function exampleObject(object $value): void
{
}

function exampleString(string $value): void
{
}

function exampleNullable(?array $value): void
{
}

function exampleDefault(string $value = 'Hi!'): void
{
}

function exampleAny($value): void
{
}

function exampleUnion(int|float $value): void
{
}

function exampleIntersection(DateTimeInterface&Stringable $value): void
{
}

function exampleMixed(mixed $value): void
{
}
