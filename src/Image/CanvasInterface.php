<?php

declare(strict_types=1);

namespace Usarise\Identicon\Image;

use Usarise\Identicon\Color\Color;

/**
 * @api
 */
interface CanvasInterface {
    public function draw(
        int $size,
        int $pixelSize,
        Color $background,
        Color $foreground,
    ): DrawInterface;
}
