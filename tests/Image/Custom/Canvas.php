<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests\Image\Custom;

use Usarise\Identicon\Color\Color;
use Usarise\Identicon\Image\CanvasInterface;

final class Canvas implements CanvasInterface {
    public function draw(
        int $size,
        int $pixelSize,
        Color $background,
        Color $foreground,
    ): Draw {
        return new Draw();
    }
}
