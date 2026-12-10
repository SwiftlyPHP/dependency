<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit;

use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Swiftly\Dependency\Parameter;
use Swiftly\Dependency\Tests\Constants;
use Swiftly\Dependency\Type\MixedConstraint;

#[CoversClass(Parameter::class)]
#[UsesClass(MixedConstraint::class)]
final class ParameterTest extends TestCase
{
    private Parameter $parameter;

    #[Override]
    protected function setUp(): void
    {
        $this->parameter = new Parameter(
            'value',
            new MixedConstraint(),
            false,
            true,
        );
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testPropertyNamesAreStable(): void
    {
        self::assertObjectHasProperty('name', $this->parameter);
        self::assertObjectHasProperty('type', $this->parameter);
        self::assertObjectHasProperty('hasDefaultValue', $this->parameter);
        self::assertObjectHasProperty('isNullable', $this->parameter);
    }
}
