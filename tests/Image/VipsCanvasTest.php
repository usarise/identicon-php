<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests\Image;

use Jcupitt\Vips;
use PHPUnit\Framework\TestCase;
use Usarise\Identicon\{Identicon, Resolution, Response};
use Usarise\Identicon\Image\Vips\Canvas as VipsCanvas;

final class VipsCanvasTest extends TestCase {
    private const int IMAGE_SIZE = 120;

    private ?string $libvipsPath = null;

    #[\Override]
    protected function setUp(): void {
        $vipsLibPath = getenv('VIPS_LIB_PATH');

        if (\in_array($vipsLibPath, [false, 'false', '0'], true)) {
            $this->markTestSkipped(
                'The environment variable "VIPS_LIB_PATH" is not set.',
            );
        }

        if ($vipsLibPath && file_exists($vipsLibPath)) {
            $this->libvipsPath = $vipsLibPath;
        }
    }

    public function testImageDriverLoad(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $this->assertInstanceOf(
            VipsCanvas::class,
            $identicon->canvas,
        );
    }

    public function testGenerate(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $generate = $identicon->generate('test');

        $finfo = new \finfo(FILEINFO_MIME);
        $buffer = $generate->output;

        $this->assertSame(
            'png',
            $generate->format,
        );

        $this->assertSame(
            'image/png',
            $generate->mimeType,
        );

        $this->assertSame(
            'image/png; charset=binary',
            $finfo->buffer(
                $buffer,
            ),
        );

        $this->assertSame(
            'image/png; charset=binary',
            $finfo->buffer(
                (string) $generate,
            ),
        );

        $this->assertInstanceOf(
            Vips\Image::class,
            $generate->image,
        );
    }

    public function testWriteToBufferOptions(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $buffer = $identicon->generate('test')->output;

        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $buffer);
        $this->assertSame('IHDR', substr($buffer, 12, 4));

        $colorType = \ord($buffer[25]);
        $this->assertSame(3, $colorType, 'Expected indexed PNG with palette (Color Type = 3)');
        $this->assertStringContainsString('PLTE', $buffer, 'PLTE palette chunk is missing in PNG');

        $idatPos = strpos($buffer, 'IDAT');
        $this->assertNotFalse($idatPos, 'IDAT chunk not found');

        $flgByte = \ord($buffer[$idatPos + 5]);
        $flevel = ($flgByte >> 6) & 0x03;
        $this->assertSame(3, $flevel, 'Expected maximum zlib compression level (FLEVEL = 3, compression = 9)');

        $compressedData = '';
        $offset = 8;
        $length = \strlen($buffer);
        while ($offset < $length) {
            $unpacked = unpack('N', substr($buffer, $offset, 4));
            if ($unpacked === false || !isset($unpacked[1]) || !\is_int($unpacked[1])) {
                break;
            }
            $chunkLen = $unpacked[1];

            $chunkType = substr($buffer, $offset + 4, 4);
            if ($chunkType === 'IDAT') {
                $compressedData .= substr($buffer, $offset + 8, $chunkLen);
            }
            $offset += 12 + $chunkLen; // 4 (len) + 4 (type) + data + 4 (crc)
        }

        $rawScanlines = zlib_decode($compressedData);
        $this->assertNotFalse($rawScanlines);
        $this->assertSame(0, \ord($rawScanlines[0]), 'Expected NONE filter (code 0)');

        $savedImage = Vips\Image::newFromBuffer($buffer);
        /** @var list<string> $fields */
        $fields = $savedImage->getFields();
        $allowedFields = [
            'width', 'height', 'bands', 'format', 'coding',
            'interpretation', 'xres', 'yres', 'xoffset', 'yoffset',
            'vips-loader', 'filename',
            'palette', 'bits-per-sample',
        ];
        $this->assertSame(
            [],
            array_diff(
                $fields,
                $allowedFields,
            ),
        );
    }

    public function testImageDefault(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/default/test.vips.png',
            $identicon->generate('test'),
        );
    }

    public function testImageSizeDividedResolution(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: 126,
            sizeDividedResolution: true,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/sizeDividedResolution/test.vips.png',
            $identicon->generate('test'),
        );
    }

    public function testImageBackground(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/color/test.background.vips.png',
            $identicon->generate(
                'test',
                '#f2f1f2',
            ),
        );
    }

    public function testImageForeground(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/color/test.foreground.vips.png',
            $identicon->generate(
                'test',
                null,
                '#84c7b5',
            ),
        );
    }

    public function testImageBackgroundForeground(): void {
        $identicon = new Identicon(
            new VipsCanvas($this->libvipsPath),
            self::IMAGE_SIZE,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/color/test.background.foreground.vips.png',
            $identicon->generate(
                'test',
                '#f2f1f2',
                '#84c7b5',
            ),
        );
    }

    public function testImageResolutionTiny(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: self::IMAGE_SIZE,
            resolution: Resolution::Tiny,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/resolution/r.tiny.vips.png',
            $identicon->generate('r'),
        );
    }

    public function testImageResolutionSmall(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: self::IMAGE_SIZE,
            resolution: Resolution::Small,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/resolution/r.small.vips.png',
            $identicon->generate('r'),
        );
    }

    public function testImageResolutionMedium(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: self::IMAGE_SIZE,
            resolution: Resolution::Medium,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/resolution/r.medium.vips.png',
            $identicon->generate('r'),
        );
    }

    public function testImageResolutionLarge(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: 126,
            resolution: Resolution::Large,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/resolution/r.large.vips.png',
            $identicon->generate('r'),
        );
    }

    public function testImageResolutionHuge(): void {
        $identicon = new Identicon(
            canvas: new VipsCanvas($this->libvipsPath),
            size: 128,
            resolution: Resolution::Huge,
        );

        $this->assertImageEqualsFile(
            __DIR__ . '/fixtures/resolution/r.huge.vips.png',
            $identicon->generate('r'),
        );
    }

    private function assertImageEqualsFile(string $expectedFilePath, Response $response): void {
        $this->assertFileExists($expectedFilePath);
        $expectedImage = Vips\Image::newFromFile($expectedFilePath);

        $image = $response->image;
        $this->assertInstanceOf(Vips\Image::class, $image);

        $this->assertSame(
            $expectedImage->width,
            $image->width,
        );
        $this->assertSame(
            $expectedImage->height,
            $image->height,
        );
        $this->assertSame(
            $expectedImage->bands,
            $image->bands,
        );
        $this->assertSame(
            $expectedImage->format,
            $image->format,
        );

        $this->assertSame(
            hash('xxh3', $expectedImage->writeToMemory()),
            hash('xxh3', $image->writeToMemory()),
        );
    }
}
