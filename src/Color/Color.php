<?php

declare(strict_types=1);

namespace Usarise\Identicon\Color;

use Usarise\Identicon\Exception\InvalidArgumentException;

/**
 * @internal
 */
final class Color implements \Stringable {
    /**
     * @var string
     */
    public const DEFAULT_BACKGROUND = '#F0F0F0';

    /**
     * @var string
     */
    public const FORMAT = '#%02x%02x%02x';

    public function __construct(
        private readonly string $color,
    ) {}

    /**
     * @param non-empty-array<int, int<0, 255>> $bytes
     */
    public static function generate(array $bytes): self {
        if (\count($bytes) < 4) {
            throw new InvalidArgumentException('Bytes array length must be a minimum of 4 elements');
        }

        // Use last 28 bits to determine HSL values.
        // source - https://github.com/dgraham/identicon/blob/v0.2.1/src/lib.rs#L28
        [$h0, $h2, $s, $l] = \array_slice($bytes, -4);

        $h1 = ($h0 & 0x0F) << 8;
        $h = ($h1 | $h2);

        // https://processing.org/reference/map_.html
        $map = static fn(int $value, int $vmin, int $vmax, int $dmin, int $dmax): float => (($value - $vmin) * ($dmax - $dmin)) / (($vmax - $vmin) + $dmin);

        $hue = $map($h, 0, 4095, 0, 360);
        $sat = $map($s, 0, 255, 0, 20);
        $lum = $map($l, 0, 255, 0, 20);

        $hsl = new Hsl(
            $hue,
            65.0 - $sat,
            75.0 - $lum,
        );

        return new self(
            \sprintf(
                self::FORMAT,
                ...$hsl->rgb(),
            ),
        );
    }

    public static function normalize(string $cssHexColor): string {
        if (\strlen($cssHexColor) !== 4 || $cssHexColor[0] !== '#') {
            return $cssHexColor;
        }

        return \sprintf(
            '#%s%s%s%s%s%s',
            $cssHexColor[1],
            $cssHexColor[1],
            $cssHexColor[2],
            $cssHexColor[2],
            $cssHexColor[3],
            $cssHexColor[3],
        );
    }

    public static function isValid(string $cssHexColor): bool {
        if (\strlen($cssHexColor) !== 7 || $cssHexColor[0] !== '#') {
            return false;
        }

        return ctype_xdigit(
            substr($cssHexColor, 1),
        );
    }

    /**
     * @return ($cssHexColor is null ? null : self)
     */
    public static function parse(?string $cssHexColor): ?self {
        if ($cssHexColor === null) {
            return null;
        }

        $normalized = self::normalize(
            $cssHexColor,
        );

        if (!self::isValid($normalized)) {
            throw new InvalidArgumentException(
                \sprintf(
                    'Invalid hex color format "%s". Expected #RGB or #RRGGBB.',
                    $cssHexColor,
                ),
            );
        }

        return new self($normalized);
    }

    /**
     * @return array<int<0, 2>, int<0, 255>>
     */
    public function toRgb(): array {
        $int = (int) hexdec(substr($this->color, 1));

        return [
            ($int >> 16) & 0xFF,
            ($int >> 8) & 0xFF,
            $int & 0xFF,
        ];
    }

    public function __toString(): string {
        return $this->color;
    }
}
