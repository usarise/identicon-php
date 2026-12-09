<?php

declare(strict_types=1);

namespace Usarise\Identicon\Image\Svg;

use Usarise\Identicon\Color\Color;
use Usarise\Identicon\Image\CanvasInterface;

/**
 * @api
 */
final class Canvas implements CanvasInterface {
    public function draw(
        int $size,
        int $pixelSize,
        Color $background,
        Color $foreground,
    ): Draw {
        return new Draw(
            new Svg(
                $size,
                (string) $background,
                (string) $foreground,
            ),
            $pixelSize,
        );
    }
}
