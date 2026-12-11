<?php

declare(strict_types=1);

namespace Usarise\Identicon;

use Usarise\Identicon\Color\Color;
use Usarise\Identicon\Exception\InvalidArgumentException;
use Usarise\Identicon\Image\CanvasInterface;

/**
 * @api
 */
final class Identicon {
    public function __construct(
        public readonly CanvasInterface $canvas,
        public readonly int $size,
        public readonly Resolution $resolution = Resolution::Medium,
        public readonly bool $sizeDividedResolution = false,
    ) {
        $this->validateSize(
            $size,
            $sizeDividedResolution,
        );
    }

    #[\NoDiscard]
    public function generate(string $string, ?string $background = null, ?string $foreground = null): Response {
        $background = Color::parse($background);
        $foreground = Color::parse($foreground);

        $binary = new Binary(
            $this->resolution,
        );

        $bytes = $binary->getBytes($string);
        $pixels = $binary->getPixels($bytes);

        $size = $this->size;
        $resolutionValue = $this->resolution->value;

        $pixelSize = intdiv($size, $resolutionValue);
        $offset = $this->sizeDividedResolution ? (($size % $resolutionValue) >> 1) : 0;

        $draw = $this->canvas->draw(
            $size,
            $pixelSize,
            $background ?? new Color(Color::DEFAULT_BACKGROUND),
            $foreground ?? Color::generate($bytes),
        );

        for ($xBlock = 0; $xBlock < $resolutionValue; ++$xBlock) {
            for ($yBlock = 0; $yBlock < $resolutionValue; ++$yBlock) {
                if (($pixels[$xBlock][$yBlock] ?? 0) === 1) {
                    $draw->pixel(
                        x: $offset + ($xBlock * $pixelSize),
                        y: $offset + ($yBlock * $pixelSize),
                    );
                }
            }
        }

        return $draw->response();
    }

    private function validateSize(int $size, bool $sizeDividedResolution): void {
        $resolutionValue = $this->resolution->value;

        if ($size < $resolutionValue) {
            throw new InvalidArgumentException(
                \sprintf(
                    'Size cannot be less than resolution (%d). The closest acceptable size is %d',
                    $resolutionValue,
                    $resolutionValue,
                ),
            );
        }

        if (!$sizeDividedResolution) {
            if (($size % $resolutionValue) !== 0) {
                $binary = new Binary($this->resolution);

                throw new InvalidArgumentException(
                    \sprintf(
                        'Size must be a multiple of %d. The closest acceptable size %d',
                        $resolutionValue,
                        $binary->getMultipleSize($size),
                    ),
                );
            }

            return;
        }

        if ((($size % $resolutionValue) % 2) !== 0) {
            throw new InvalidArgumentException(
                \sprintf(
                    'Size %d cannot be symmetrically divided for resolution %d. The closest acceptable size is %d',
                    $size,
                    $resolutionValue,
                    $size + 1,
                ),
            );
        }
    }
}
