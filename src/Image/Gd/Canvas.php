<?php

declare(strict_types=1);

namespace Usarise\Identicon\Image\Gd;

use Usarise\Identicon\Color\Color;
use Usarise\Identicon\Exception\RuntimeException;
use Usarise\Identicon\Image\CanvasInterface;

/**
 * @api
 */
final class Canvas implements CanvasInterface {
    public function __construct() {
        if (!\extension_loaded('gd')) {
            throw new RuntimeException(
                'The "gd" extension is not available',
            );
        }
    }

    /**
     * @param int<1, max> $size
     */
    public function draw(
        int $size,
        int $pixelSize,
        Color $background,
        Color $foreground,
    ): Draw {
        $image = imagecreate(
            width: $size,
            height: $size,
        );

        return new Draw(
            image: $this->image(
                $image,
                $background,
            ),
            foreground: $this->colorallocate(
                $image,
                $foreground,
            ),
            bottomRight: $pixelSize - 1,
        );
    }

    private function image(\GdImage $image, Color $background): \GdImage {
        imagefill(
            image: $image,
            x: 0,
            y: 0,
            color: $this->colorallocate(
                $image,
                $background,
            ),
        );

        return $image;
    }

    private function colorallocate(\GdImage $image, Color $color): int {
        $colorallocate = imagecolorallocate(
            $image,
            ...$color->toRgb(),
        );

        if ($colorallocate === false) {
            throw new RuntimeException(
                'Color allocation failed',
            );
        }

        return $colorallocate;
    }
}
