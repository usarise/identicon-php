<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests\Color;

use PHPUnit\Framework\TestCase;
use Usarise\Identicon\{Binary, Resolution};
use Usarise\Identicon\Color\Color;
use Usarise\Identicon\Exception\InvalidArgumentException;

final class ColorTest extends TestCase {
    public function testDefaultBackground(): void {
        $this->assertSame(
            '#F0F0F0',
            Color::DEFAULT_BACKGROUND,
        );
    }

    public function testColorFormat(): void {
        $this->assertSame(
            '#%02x%02x%02x',
            Color::FORMAT,
        );
    }

    public function testConstruct(): void {
        $background = new Color('#f2f1f2');
        $foreground = new Color('#55c878');

        $this->assertSame(
            '#f2f1f2',
            (string) $background,
        );
        $this->assertSame(
            '#55c878',
            (string) $foreground,
        );

        $this->assertSame(
            [242, 241, 242],
            $background->toRgb(),
        );
        $this->assertSame(
            [85, 200, 120],
            $foreground->toRgb(),
        );
    }

    public function testParse(): void {
        /** @var string|null $cssHexColor */
        $cssHexColor = null;

        $this->assertNull(
            Color::parse($cssHexColor),
        );

        $background = Color::parse('#f2f1f2');
        $foreground = Color::parse('#55c878');

        $this->assertSame(
            '#f2f1f2',
            (string) $background,
        );
        $this->assertSame(
            '#55c878',
            (string) $foreground,
        );

        $this->assertSame(
            [242, 241, 242],
            $background->toRgb(),
        );
        $this->assertSame(
            [85, 200, 120],
            $foreground->toRgb(),
        );
    }

    public function testParseNormalize(): void {
        $background = Color::parse('#fff');
        $foreground = Color::parse('#def');

        $this->assertSame(
            '#ffffff',
            (string) $background,
        );
        $this->assertSame(
            '#ddeeff',
            (string) $foreground,
        );
        $this->assertSame(
            [255, 255, 255],
            $background->toRgb(),
        );
        $this->assertSame(
            [221, 238, 255],
            $foreground->toRgb(),
        );
    }

    public function testNormalize(): void {
        $this->assertSame(
            '#ffffff',
            Color::normalize('#fff'),
        );
        $this->assertSame(
            '#ddeeff',
            Color::normalize('#def'),
        );
        $this->assertSame(
            '###ffff',
            Color::normalize('##ff'),
        );
    }

    public function testNormalizeUnchanged(): void {
        $this->assertSame(
            '#f',
            Color::normalize('#f'),
        );
        $this->assertSame(
            '#ffffff',
            Color::normalize('#ffffff'),
        );
        $this->assertSame(
            '#ffffffff',
            Color::normalize('#ffffffff'),
        );
        $this->assertSame(
            '#',
            Color::normalize('#'),
        );
        $this->assertSame(
            'f',
            Color::normalize('f'),
        );
        $this->assertSame(
            '',
            Color::normalize(''),
        );
    }

    public function testIsValid(): void {
        $this->assertTrue(
            Color::isValid('#F0F0F0'),
        );

        $this->assertTrue(
            Color::isValid('#f2f1f2'),
        );
    }

    public function testIsValidFalse(): void {
        $this->assertFalse(
            Color::isValid('#000'),
        );

        $this->assertFalse(
            Color::isValid('#0000000'),
        );

        $this->assertFalse(
            Color::isValid('##FFFFF'),
        );

        $this->assertFalse(
            Color::isValid('FFFFFFF'),
        );

        $this->assertFalse(
            Color::isValid('invalid'),
        );

        $this->assertFalse(
            Color::isValid('#TEST00'),
        );
    }

    public function testParseException(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid hex color format "invalid". Expected #RGB or #RRGGBB.');

        Color::parse('invalid');
    }

    public function testGenerateException(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Bytes array length must be a minimum of 4 elements');

        Color::generate([0]);
    }

    public function testGenerate(): void {
        $color = Color::generate(
            (new Binary(
                Resolution::Medium,
            ))
            ->getBytes('test'),
        );

        $this->assertSame(
            '#55c878',
            (string) $color,
        );
        $this->assertSame(
            [85, 200, 120],
            $color->toRgb(),
        );
    }
}
