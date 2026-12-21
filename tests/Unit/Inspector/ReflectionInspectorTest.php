<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit\Inspector;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Swiftly\Dependency\Exception\ReflectionException;
use Swiftly\Dependency\Inspector\ReflectionInspector;
use Swiftly\Dependency\Parameter;
use Swiftly\Dependency\Tests\Trait\AssertParameterMatchTrait;
use Swiftly\Dependency\Tests\Trait\ExampleClassTrait;
use Swiftly\Dependency\Tests\Trait\ExampleFunctionTrait;
use Swiftly\Dependency\Tests\Trait\ExampleMethodTrait;
use Swiftly\Dependency\Type;
use Swiftly\Dependency\Type\ArrayConstraint;
use Swiftly\Dependency\Type\BoolConstraint;
use Swiftly\Dependency\Type\ClassConstraint;
use Swiftly\Dependency\Type\FloatConstraint;
use Swiftly\Dependency\Type\IntConstraint;
use Swiftly\Dependency\Type\IntersectionConstraint;
use Swiftly\Dependency\Type\MixedConstraint;
use Swiftly\Dependency\Type\ObjectConstraint;
use Swiftly\Dependency\Type\StringConstraint;
use Swiftly\Dependency\Type\UnionConstraint;

use function count;


#[CoversClass(ReflectionInspector::class)]
#[CoversClass(ReflectionException::class)]
#[UsesClass(Parameter::class)]
#[UsesClass(Type::class)]
#[UsesClass(ArrayConstraint::class)]
#[UsesClass(BoolConstraint::class)]
#[UsesClass(ClassConstraint::class)]
#[UsesClass(FloatConstraint::class)]
#[UsesClass(IntConstraint::class)]
#[UsesClass(IntersectionConstraint::class)]
#[UsesClass(MixedConstraint::class)]
#[UsesClass(ObjectConstraint::class)]
#[UsesClass(StringConstraint::class)]
#[UsesClass(UnionConstraint::class)]
final class ReflectionInspectorTest extends TestCase
{
    use AssertParameterMatchTrait;

    use ExampleClassTrait;
    use ExampleFunctionTrait;
    use ExampleMethodTrait;

    private ReflectionInspector $inspector;

    #[Override]
    protected function setUp(): void
    {
        $this->inspector = new ReflectionInspector();
    }

    #[DataProvider('exampleClassProvider')]
    public function testCanInspectParametersOfClassConstructor(
        string $className,
        array $expectedParameters,
    ): void {
        $parameters = $this->inspector->inspectClass($className);

        foreach ($expectedParameters as $position => [
            $expectedName,
            $expectedType,
            $expectedTypeString,
        ]) {
            self::assertParameterMatch(
                $expectedName,
                $expectedType,
                $expectedTypeString,
                $parameters[$position],
            );
        }

        self::assertCount(count($expectedParameters), $parameters);
    }

    #[DataProvider('exampleMethodProvider')]
    #[TestDox('Can inspect parameters of method')]
    public function testCanInspectParametersOfMethodWithClassName(
        string|object $classOrObject,
        string $methodName,
        array $expectedParameters,
    ): void {
        $parameters = $this->inspector->inspectMethod($classOrObject, $methodName);

        foreach ($expectedParameters as $position => [
            $expectedName,
            $expectedType,
            $expectedTypeString,
        ]) {
            self::assertParameterMatch(
                $expectedName,
                $expectedType,
                $expectedTypeString,
                $parameters[$position],
            );
        }

        self::assertCount(count($expectedParameters), $parameters);
    }

    #[DataProvider('exampleFunctionProvider')]
    public function testCanInspectParametersOfFunction(
        string $functionName,
        array $expectedParameters,
    ): void {
        $parameters = $this->inspector->inspectFunction($functionName);

        foreach ($expectedParameters as $position => [
            $expectedName,
            $expectedType,
            $expectedTypeString,
        ]) {
            self::assertParameterMatch(
                $expectedName,
                $expectedType,
                $expectedTypeString,
                $parameters[$position],
            );
        }

        self::assertCount(count($expectedParameters), $parameters);
    }

    public function testWillThrowIfClassDoesNotExist(): void
    {
        self::expectException(ReflectionException::class);
        self::expectExceptionMessage("class 'FooBar'");

        $this->inspector->inspectClass('FooBar');
    }

    public function testWillThrowIfClassDoesNotExistForMethod(): void
    {
        self::expectException(ReflectionException::class);
        self::expectExceptionMessage("class 'FooBar'");

        $this->inspector->inspectMethod('FooBar', 'toString');
    }

    #[DataProvider('exampleClassNameOrInstanceProvider')]
    public function testWillThrowIfMethodDoesNotExist(
        string|object $classNameOrObject,
    ): void {
        self::expectException(ReflectionException::class);
        self::expectExceptionMessage("method 'FakeClass::toString()'");

        $this->inspector->inspectMethod($classNameOrObject, 'toString');
    }

    public function testWillThrowIfFunctionDoesNotExist(): void
    {
        self::expectException(ReflectionException::class);
        self::expectExceptionMessage("function 'strwhen()'");

        $this->inspector->inspectFunction('strwhen');
    }
}
