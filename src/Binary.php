<?php

declare(strict_types=1);

namespace Usarise\Identicon;

/**
 * @internal
 */
final class Binary {
    public function __construct(
        private readonly Resolution $resolution,
    ) {}

    /**
     * @return list<int>
     */
    public function getBytes(string $str): array {
        $bytes = [];

        $hash = hash(
            algo: 'md5',
            data: $str,
            binary: true,
        );

        for ($i = 0; $i < 16; $i++) {
            $bytes[] = \ord($hash[$i]);
        }

        return $bytes;
    }

    /**
     * @param list<int> $bytes
     */
    public function getBinStr(array $bytes): string {
        $resolution = $this->resolution->value;

        $bin = '';
        foreach ($bytes as $byte) {
            $bin .= \sprintf('%08b', $byte);
        }

        return substr(
            string: $bin,
            offset: 0,
            length: ($resolution * $resolution) >> 1,
        );
    }

    /**
     * @param list<int> $bytes
     * @return list<list<0|1>>
     */
    public function getPixels(array $bytes): array {
        $resolution = $this->resolution->value;

        $binaryList = str_split(
            $this->getBinStr($bytes),
        );

        $matrix = [];
        $level = 0;

        foreach ($binaryList as $key => $value) {
            $levelEnd = ($key + 1) % $resolution === 0;

            $matrix[$level][] = match (true) {
                // Entry level is padding
                $level === 0 => 0,
                // Level start is padding
                $key % $resolution === 0 => 0,
                // Level end is padding
                $levelEnd => 0,
                // Converting string to binary number
                default => $value === '1' ? 1 : 0,
            };

            if ($levelEnd) {
                ++$level;
            }
        }

        return [
            ...$matrix,
            ...array_reverse($matrix),
        ];
    }

    public function getMultipleSize(int $size): int {
        $resolution = $this->resolution->value;

        if (($size % $resolution) !== 0) {
            return (intdiv($size, $resolution) + 1) * $resolution;
        }

        return $size;
    }
}
