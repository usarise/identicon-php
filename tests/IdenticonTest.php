<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests;

use Usarise\Identicon\Exception\InvalidArgumentException;
use Usarise\Identicon\{Identicon, Resolution};
use Usarise\IdenticonTests\Image\Custom\Canvas as CustomCanvas;

final class IdenticonTest extends IdenticonTestCase {
    private const int IMAGE_SIZE = 420;

    public function testCustomCanvas(): void {
        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $this->assertInstanceOf(
            CustomCanvas::class,
            $identicon->canvas,
        );
    }

    public function testDefaultValue(): void {
        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $this->assertSame(
            12,
            $identicon->resolution->value,
        );

        $this->assertFalse(
            $identicon->allowAnyEvenSize,
        );
    }

    public function testBadSizeMultipleOfMedium(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be a multiple of 12. The closest acceptable size 132');

        new Identicon(
            canvas: new CustomCanvas(),
            size: 126,
            allowAnyEvenSize: false,
        );
    }

    public function testBadSizeMultipleOfLarge(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be a multiple of 14. The closest acceptable size 126');

        new Identicon(
            canvas: new CustomCanvas(),
            size: 120,
            resolution: Resolution::Large,
            allowAnyEvenSize: false,
        );
    }

    public function testBadSizeNegative(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Size cannot be less than resolution (12). The closest acceptable size is 12',
        );

        new Identicon(
            canvas: new CustomCanvas(),
            size: -120,
        );
    }

    public function testBadSizeZero(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Size cannot be less than resolution (12). The closest acceptable size is 12',
        );

        new Identicon(
            canvas: new CustomCanvas(),
            size: 0,
        );
    }

    public function testBadSizeLessResolution(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Size cannot be less than resolution (12). The closest acceptable size is 12',
        );

        new Identicon(
            canvas: new CustomCanvas(),
            size: 10,
        );
    }

    public function testBadAllowAnyEvenSize(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Size 101 cannot be symmetrically divided for resolution 12. The closest acceptable size is 102',
        );

        new Identicon(
            canvas: new CustomCanvas(),
            size: 101,
            allowAnyEvenSize: true,
        );
    }

    public function testSize(): void {
        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $this->assertSame(
            self::IMAGE_SIZE,
            $identicon->size,
        );

        $identicon = new Identicon(
            canvas: new CustomCanvas(),
            size: 120,
        );

        $this->assertSame(
            120,
            $identicon->size,
        );
    }

    public function testAllowAnyEvenSize(): void {
        $identicon = new Identicon(
            canvas: new CustomCanvas(),
            size: 126,
            allowAnyEvenSize: true,
        );

        $this->assertSame(
            126,
            $identicon->size,
        );

        $this->assertTrue(
            $identicon->allowAnyEvenSize,
        );
    }

    public function testBadSizeResolution(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be a multiple of 8. The closest acceptable size 424');

        new Identicon(
            canvas: new CustomCanvas(),
            size: self::IMAGE_SIZE,
            resolution: Resolution::Tiny,
            allowAnyEvenSize: false,
        );
    }

    public function testResolution(): void {
        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $this->assertSame(
            12,
            $identicon->resolution->value,
        );

        $identicon = new Identicon(
            canvas: new CustomCanvas(),
            size: 128,
            resolution: Resolution::Huge,
            allowAnyEvenSize: false,
        );

        $this->assertSame(
            16,
            $identicon->resolution->value,
        );
    }

    public function testBackgroundException(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid hex color format "invalid". Expected #RGB or #RRGGBB.');

        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $_ = $identicon->generate(
            string: 'test',
            background: 'invalid',
        );
    }

    public function testForegroundException(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid hex color format "invalid". Expected #RGB or #RRGGBB.');

        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $_ = $identicon->generate(
            string: 'test',
            foreground: 'invalid',
        );
    }

    public function testGenerate(): void {
        $identicon = new Identicon(
            new CustomCanvas(),
            self::IMAGE_SIZE,
        );

        $generate = $identicon->generate('test');

        $this->assertSame(
            'tmp',
            $generate->format,
        );

        $this->assertSame(
            'test response',
            $generate->output,
        );

        $this->assertSame(
            'test response',
            (string) $generate,
        );

        $generate->save(
            $file = self::TEMP_GENERATE,
        );

        $this->assertSame(
            'test response',
            file_get_contents($file),
        );
    }
}
