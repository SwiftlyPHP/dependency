<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit;

use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionFunction;
use ReflectionFunctionAbstract;
use ReflectionMethod;
use Swiftly\Dependency\Debug;

#[CoversClass(Debug::class)]
final class DebugTest extends TestCase
{
    #[DataProvider('provideFunctions')]
    public function testCanOutputFunctionName(
        string $functionName,
        ReflectionFunctionAbstract $function,
    ): void {
        self::assertSame($functionName, Debug::getFunctionName($function));
    }

    public static function provideFunctions(): iterable
    {
        return [
            'function' => [
                'strlen',
                new ReflectionFunction('strlen'),
            ],
            'instance method' => [
                'Swiftly\Dependency\Tests\Unit\DebugTest::provideFunctions',
                new ReflectionMethod(self::class, 'provideFunctions'),
            ],
            'static method' => [
                'DateTime::createFromFormat',
                new ReflectionMethod(DateTime::class, 'createFromFormat'),
            ],
        ];
    }
}
