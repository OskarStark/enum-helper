<?php

declare(strict_types=1);

/**
 * This file is part of oskarstark/enum-helper.
 *
 * (c) Oskar Stark <oskarstark@googlemail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace OskarStark\Enum\Test;

use OskarStark\Enum\Trait\Comparable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

abstract class EnumTestCase extends TestCase
{
    #[Test]
    final public function numberOfValues(): void
    {
        self::assertCount(
            static::getNumberOfValues(),
            static::getClass()::cases(),
        );
    }

    #[Test]
    final public function equalsOneOf(): void
    {
        $cases = self::getComparableCases();

        if (null === $cases || !method_exists($cases[0], 'equalsOneOf')) {
            $this->expectNotToPerformAssertions();

            return;
        }

        [$valueOne, $valueTwo] = $cases;

        $values = [$valueOne, $valueTwo];

        shuffle($values);

        self::assertTrue($valueOne->equalsOneOf($values));
        self::assertFalse($valueOne->equalsOneOf([$valueTwo]));
    }

    #[Test]
    final public function equals(): void
    {
        $cases = self::getComparableCases();

        if (null === $cases || !method_exists($cases[0], 'equals')) {
            $this->expectNotToPerformAssertions();

            return;
        }

        [$valueOne, $valueTwo] = $cases;

        self::assertTrue($valueOne->equals($valueOne));
        self::assertFalse($valueOne->equals($valueTwo));
    }

    #[Test]
    final public function notEquals(): void
    {
        $cases = self::getComparableCases();

        if (null === $cases || !method_exists($cases[0], 'notEquals')) {
            $this->expectNotToPerformAssertions();

            return;
        }

        [$valueOne, $valueTwo] = $cases;

        self::assertFalse($valueOne->notEquals($valueOne));
        self::assertTrue($valueOne->notEquals($valueTwo));
    }

    /**
     * @return class-string<\UnitEnum>
     */
    abstract protected static function getClass(): string;

    abstract protected static function getNumberOfValues(): int;

    /**
     * Returns the first two cases of the enum under test, or null if the enum
     * does not use the Comparable trait or has less than two cases.
     *
     * @return null|array{\UnitEnum, \UnitEnum}
     */
    private static function getComparableCases(): ?array
    {
        $class = static::getClass();

        if (!\in_array(Comparable::class, class_uses($class), true)) {
            return null;
        }

        $cases = $class::cases();

        if (2 > \count($cases)) {
            return null;
        }

        return [$cases[0], $cases[1]];
    }
}
