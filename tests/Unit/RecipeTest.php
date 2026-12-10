<?php declare(strict_types=1);

namespace Swiftly\Dependency\Tests\Unit;

use DateTimeImmutable;
use DateTimeInterface;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Swiftly\Dependency\Recipe;
use Swiftly\Dependency\Tests\Constants;

#[CoversClass(Recipe::class)]
final class RecipeTest extends TestCase
{
    private Recipe $recipe;

    #[Override]
    protected function setUp(): void
    {
        $this->recipe = new Recipe(
            DateTimeInterface::class,
            static fn () => new DateTimeImmutable(),
        );
    }

    public function testCanSetTags(): void
    {
        self::assertEmpty($this->recipe->tags);

        $tags = ['date', 'time', 'datetime'];

        $this->recipe->setTags($tags);

        self::assertSame($tags, $this->recipe->tags);
    }

    public function testCanTellIfTagSet(): void
    {
        self::assertFalse($this->recipe->hasTag('date'));
        self::assertFalse($this->recipe->hasTag('time'));
        self::assertFalse($this->recipe->hasTag('datetime'));

        $tags = ['date', 'time', 'datetime'];

        $this->recipe->setTags($tags);

        self::assertTrue($this->recipe->hasTag('date'));
        self::assertTrue($this->recipe->hasTag('time'));
        self::assertTrue($this->recipe->hasTag('datetime'));
    }

    public function testCanSetArguments(): void
    {
        self::assertEmpty($this->recipe->arguments);

        $arguments = ['datetime' => 'now', 'timezone' => null];

        $this->recipe->setArguments($arguments);

        self::assertSame($arguments, $this->recipe->arguments);
    }

    public function testCanMarkAsSingleton(): void
    {
        self::assertTrue($this->recipe->isSingleton);

        $this->recipe->setSingleton(false);

        self::assertFalse($this->recipe->isSingleton);
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testIsSingletonByDefault(): void
    {
        self::assertTrue($this->recipe->isSingleton);
    }

    #[Group(Constants::COMPATIBILITY)]
    public function testPropertyNamesAreStable(): void
    {
        self::assertObjectHasProperty('className', $this->recipe);
        self::assertObjectHasProperty('factory', $this->recipe);
        self::assertObjectHasProperty('tags', $this->recipe);
        self::assertObjectHasProperty('arguments', $this->recipe);
        self::assertObjectHasProperty('isSingleton', $this->recipe);
    }
}
