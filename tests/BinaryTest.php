<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests;

use PHPUnit\Framework\TestCase;
use Usarise\Identicon\{Binary, Resolution};

final class BinaryTest extends TestCase {
    public function testBytes(): void {
        $binary = new Binary(Resolution::Medium);

        $this->assertSame(
            [
                0 => 9,
                1 => 143,
                2 => 107,
                3 => 205,
                4 => 70,
                5 => 33,
                6 => 211,
                7 => 115,
                8 => 202,
                9 => 222,
                10 => 78,
                11 => 131,
                12 => 38,
                13 => 39,
                14 => 180,
                15 => 246,
            ],
            $binary->bytes('test'),
        );
    }

    public function testBinStrDefault(): void {
        $binary = new Binary(Resolution::Medium);

        $this->assertSame(
            '000010011000111101101011110011010100011000100001110100110111001111001010',
            $binary->halfBitMask(
                $binary->bytes('test'),
            ),
        );
    }

    public function testBinStrResolutionTiny(): void {
        $binary = new Binary(Resolution::Tiny);

        $this->assertSame(
            '01001011010000111011000010101110',
            $binary->halfBitMask(
                $binary->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionSmall(): void {
        $binary = new Binary(Resolution::Small);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000',
            $binary->halfBitMask(
                $binary->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionMedium(): void {
        $binary = new Binary(Resolution::Medium);

        $this->assertSame(
            '010010110100001110110000101011101110001101010110001001001100110110010101',
            $binary->halfBitMask(
                $binary->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionLarge(): void {
        $binary = new Binary(Resolution::Large);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000100100110011011001010110111001000100000001100010',
            $binary->halfBitMask(
                $binary->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionHuge(): void {
        $binary = new Binary(Resolution::Huge);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000100100110011011001010110111001000100000001100010011011001111011100001000110001',
            $binary->halfBitMask(
                $binary->bytes('r'),
            ),
        );
    }

    public function testPixelsDefault(): void {
        $binary = new Binary(Resolution::Medium);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                [0, 1, 1, 1, 0, 1, 1, 0, 1, 0, 1, 0],
                [0, 1, 0, 0, 1, 1, 0, 1, 0, 1, 0, 0],
                [0, 1, 1, 0, 0, 0, 1, 0, 0, 0, 0, 0],
                [0, 1, 0, 1, 0, 0, 1, 1, 0, 1, 1, 0],
                [0, 0, 1, 1, 1, 1, 0, 0, 1, 0, 1, 0],
                [0, 0, 1, 1, 1, 1, 0, 0, 1, 0, 1, 0],
                [0, 1, 0, 1, 0, 0, 1, 1, 0, 1, 1, 0],
                [0, 1, 1, 0, 0, 0, 1, 0, 0, 0, 0, 0],
                [0, 1, 0, 0, 1, 1, 0, 1, 0, 1, 0, 0],
                [0, 1, 1, 1, 0, 1, 1, 0, 1, 0, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('test'),
            ),
        );
    }

    public function testPixelsResolutionTiny(): void {
        $binary = new Binary(Resolution::Tiny);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0],
                [0, 1, 0, 0, 0, 0, 1, 0],
                [0, 0, 1, 1, 0, 0, 0, 0],
                [0, 0, 1, 0, 1, 1, 1, 0],
                [0, 0, 1, 0, 1, 1, 1, 0],
                [0, 0, 1, 1, 0, 0, 0, 0],
                [0, 1, 0, 0, 0, 0, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionSmall(): void {
        $binary = new Binary(Resolution::Small);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 1, 1, 1, 0, 1, 0],
                [0, 0, 0, 0, 1, 0, 1, 0, 1, 0],
                [0, 0, 1, 1, 1, 0, 0, 0, 1, 0],
                [0, 1, 0, 1, 0, 1, 1, 0, 0, 0],
                [0, 1, 0, 1, 0, 1, 1, 0, 0, 0],
                [0, 0, 1, 1, 1, 0, 0, 0, 1, 0],
                [0, 0, 0, 0, 1, 0, 1, 0, 1, 0],
                [0, 0, 0, 0, 1, 1, 1, 0, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionMedium(): void {
        $binary = new Binary(Resolution::Medium);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                [0, 0, 1, 1, 1, 0, 1, 1, 0, 0, 0, 0],
                [0, 0, 1, 0, 1, 1, 1, 0, 1, 1, 1, 0],
                [0, 0, 1, 1, 0, 1, 0, 1, 0, 1, 1, 0],
                [0, 0, 1, 0, 0, 1, 0, 0, 1, 1, 0, 0],
                [0, 1, 0, 1, 1, 0, 0, 1, 0, 1, 0, 0],
                [0, 1, 0, 1, 1, 0, 0, 1, 0, 1, 0, 0],
                [0, 0, 1, 0, 0, 1, 0, 0, 1, 1, 0, 0],
                [0, 0, 1, 1, 0, 1, 0, 1, 0, 1, 1, 0],
                [0, 0, 1, 0, 1, 1, 1, 0, 1, 1, 1, 0],
                [0, 0, 1, 1, 1, 0, 1, 1, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionLarge(): void {
        $binary = new Binary(Resolution::Large);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                [0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 1, 0, 1, 0],
                [0, 1, 1, 0, 1, 1, 1, 0, 0, 0, 1, 1, 0, 0],
                [0, 1, 0, 1, 1, 0, 0, 0, 1, 0, 0, 1, 0, 0],
                [0, 1, 0, 0, 1, 1, 0, 1, 1, 0, 0, 1, 0, 0],
                [0, 1, 1, 0, 1, 1, 1, 0, 0, 1, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 1, 0],
                [0, 1, 1, 0, 1, 1, 1, 0, 0, 1, 0, 0, 0, 0],
                [0, 1, 0, 0, 1, 1, 0, 1, 1, 0, 0, 1, 0, 0],
                [0, 1, 0, 1, 1, 0, 0, 0, 1, 0, 0, 1, 0, 0],
                [0, 1, 1, 0, 1, 1, 1, 0, 0, 0, 1, 1, 0, 0],
                [0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 1, 0, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionHuge(): void {
        $binary = new Binary(Resolution::Huge);

        $this->assertSame(
            [
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                [0, 0, 1, 1, 0, 0, 0, 0, 1, 0, 1, 0, 1, 1, 1, 0],
                [0, 1, 1, 0, 0, 0, 1, 1, 0, 1, 0, 1, 0, 1, 1, 0],
                [0, 0, 1, 0, 0, 1, 0, 0, 1, 1, 0, 0, 1, 1, 0, 0],
                [0, 0, 0, 1, 0, 1, 0, 1, 1, 0, 1, 1, 1, 0, 0, 0],
                [0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0],
                [0, 0, 0, 1, 1, 0, 1, 1, 0, 0, 1, 1, 1, 1, 0, 0],
                [0, 1, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, 0, 0, 0, 0],
                [0, 1, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, 0, 0, 0, 0],
                [0, 0, 0, 1, 1, 0, 1, 1, 0, 0, 1, 1, 1, 1, 0, 0],
                [0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0],
                [0, 0, 0, 1, 0, 1, 0, 1, 1, 0, 1, 1, 1, 0, 0, 0],
                [0, 0, 1, 0, 0, 1, 0, 0, 1, 1, 0, 0, 1, 1, 0, 0],
                [0, 1, 1, 0, 0, 0, 1, 1, 0, 1, 0, 1, 0, 1, 1, 0],
                [0, 0, 1, 1, 0, 0, 0, 0, 1, 0, 1, 0, 1, 1, 1, 0],
                [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ],
            $binary->pixels(
                $binary->bytes('r'),
            ),
        );
    }
}
