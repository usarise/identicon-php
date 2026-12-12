<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests;

use PHPUnit\Framework\TestCase;
use Usarise\Identicon\{Matrix, Resolution};

final class MatrixTest extends TestCase {
    public function testBytes(): void {
        $matrix = new Matrix(Resolution::Medium);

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
            $matrix->bytes('test'),
        );
    }

    public function testBinStrDefault(): void {
        $matrix = new Matrix(Resolution::Medium);

        $this->assertSame(
            '000010011000111101101011110011010100011000100001110100110111001111001010',
            $matrix->halfBitMask(
                $matrix->bytes('test'),
            ),
        );
    }

    public function testBinStrResolutionTiny(): void {
        $matrix = new Matrix(Resolution::Tiny);

        $this->assertSame(
            '01001011010000111011000010101110',
            $matrix->halfBitMask(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionSmall(): void {
        $matrix = new Matrix(Resolution::Small);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000',
            $matrix->halfBitMask(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionMedium(): void {
        $matrix = new Matrix(Resolution::Medium);

        $this->assertSame(
            '010010110100001110110000101011101110001101010110001001001100110110010101',
            $matrix->halfBitMask(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionLarge(): void {
        $matrix = new Matrix(Resolution::Large);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000100100110011011001010110111001000100000001100010',
            $matrix->halfBitMask(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testBinStrResolutionHuge(): void {
        $matrix = new Matrix(Resolution::Huge);

        $this->assertSame(
            '01001011010000111011000010101110111000110101011000100100110011011001010110111001000100000001100010011011001111011100001000110001',
            $matrix->halfBitMask(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testPixelsDefault(): void {
        $matrix = new Matrix(Resolution::Medium);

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
            $matrix->pixels(
                $matrix->bytes('test'),
            ),
        );
    }

    public function testPixelsResolutionTiny(): void {
        $matrix = new Matrix(Resolution::Tiny);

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
            $matrix->pixels(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionSmall(): void {
        $matrix = new Matrix(Resolution::Small);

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
            $matrix->pixels(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionMedium(): void {
        $matrix = new Matrix(Resolution::Medium);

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
            $matrix->pixels(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionLarge(): void {
        $matrix = new Matrix(Resolution::Large);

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
            $matrix->pixels(
                $matrix->bytes('r'),
            ),
        );
    }

    public function testPixelsResolutionHuge(): void {
        $matrix = new Matrix(Resolution::Huge);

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
            $matrix->pixels(
                $matrix->bytes('r'),
            ),
        );
    }
}
