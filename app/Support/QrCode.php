<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Self-contained ISO/IEC 18004 QR Code encoder (Byte mode, EC Level M, Versions 1–10).
 * Generates crisp vector SVG with quiet zone and zero external dependencies.
 */
final class QrCode
{
    /**
     * EC Level M specifications per version:
     * [version => [totalCodewords, ecPerBlock, g1Blocks, g1DataCw, g2Blocks, g2DataCw, alignmentCoords]]
     *
     * @var array<int, array{0: int, 1: int, 2: int, 3: int, 4: int, 5: int, 6: list<int>}>
     */
    private const array VERSION_SPECS_M = [
        1 => [26, 10, 1, 16, 0, 0, []],
        2 => [44, 16, 1, 28, 0, 0, [6, 18]],
        3 => [70, 26, 1, 44, 0, 0, [6, 22]],
        4 => [100, 18, 2, 32, 0, 0, [6, 26]],
        5 => [134, 24, 2, 43, 0, 0, [6, 30]],
        6 => [172, 16, 4, 27, 0, 0, [6, 34]],
        7 => [196, 18, 4, 31, 0, 0, [6, 22, 38]],
        8 => [242, 22, 2, 38, 2, 39, [6, 24, 42]],
        9 => [292, 22, 3, 36, 2, 37, [6, 26, 46]],
        10 => [346, 26, 4, 43, 1, 44, [6, 28, 50]],
    ];

    /**
     * Precomputed 15-bit format strings for EC Level M (00) and masks 0..7 (already XORed with 0x5412).
     *
     * @var array<int, int>
     */
    private const array FORMAT_INFO_M = [
        0 => 0x5412,
        1 => 0x5125,
        2 => 0x5E7C,
        3 => 0x5B4B,
        4 => 0x45F9,
        5 => 0x40CE,
        6 => 0x4F97,
        7 => 0x4AA0,
    ];

    /**
     * Precomputed 18-bit version info strings for Versions 7..10.
     *
     * @var array<int, int>
     */
    private const array VERSION_INFO = [
        7 => 0x07C94,
        8 => 0x085BC,
        9 => 0x09A99,
        10 => 0x0A4D3,
    ];

    /**
     * Generate a clean, print-ready SVG string for the given payload.
     */
    public static function svg(string $payload, int $quietZone = 4, string $darkColor = '#111827', string $lightColor = '#ffffff'): string
    {
        $matrix = self::encodeMatrix($payload);
        $size = count($matrix);
        $quiet = max(2, min(8, $quietZone));
        $viewSize = $size + ($quiet * 2);

        $pathSegments = [];
        for ($y = 0; $y < $size; $y++) {
            $x = 0;
            while ($x < $size) {
                if (! $matrix[$y][$x]) {
                    $x++;

                    continue;
                }
                $runStart = $x;
                while ($x < $size && $matrix[$y][$x]) {
                    $x++;
                }
                $runLen = $x - $runStart;
                $px = $runStart + $quiet;
                $py = $y + $quiet;
                $pathSegments[] = "M{$px},{$py}h{$runLen}v1h-{$runLen}z";
            }
        }

        $safeDark = preg_match('/^#[0-9a-fA-F]{3,8}$/', $darkColor) ? $darkColor : '#111827';
        $safeLight = preg_match('/^#[0-9a-fA-F]{3,8}$/', $lightColor) ? $lightColor : '#ffffff';
        $pathData = implode('', $pathSegments);

        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$viewSize.' '.$viewSize.'" '
            .'width="512" height="512" shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            .'<rect width="'.$viewSize.'" height="'.$viewSize.'" fill="'.$safeLight.'"/>'
            .'<path d="'.$pathData.'" fill="'.$safeDark.'"/>'
            .'</svg>';
    }

    /**
     * Encode UTF-8 payload into a boolean 2D module matrix (true = dark, false = light).
     *
     * @return list<list<bool>>
     */
    public static function encodeMatrix(string $payload): array
    {
        $bytes = array_values(unpack('C*', $payload) ?: []);
        $byteLen = count($bytes);
        if ($byteLen === 0) {
            throw new InvalidArgumentException('QR payload cannot be empty.');
        }

        $version = self::selectVersion($byteLen);
        $spec = self::VERSION_SPECS_M[$version];
        $size = ($version * 4) + 17;

        $codewords = self::buildCodewords($bytes, $version, $spec);
        [$baseModules, $isFunction] = self::buildFunctionPatterns($version, $size, $spec[6]);
        self::placeDataBits($baseModules, $isFunction, $codewords, $size);

        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $baseModules;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = self::applyMask($baseModules, $isFunction, $mask, $size);
            self::drawFormatBits($candidate, $mask, $size);
            if ($version >= 7) {
                self::drawVersionBits($candidate, $version, $size);
            }
            $penalty = self::computePenalty($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        // Ensure chosen mask format bits are intact
        self::drawFormatBits($bestMatrix, $bestMask, $size);

        return $bestMatrix;
    }

    private static function selectVersion(int $byteLen): int
    {
        foreach (self::VERSION_SPECS_M as $version => $spec) {
            $dataCodewords = ($spec[2] * $spec[3]) + ($spec[4] * $spec[5]);
            $countBits = $version <= 9 ? 8 : 16;
            $requiredBits = 4 + $countBits + ($byteLen * 8);
            if ($requiredBits <= $dataCodewords * 8) {
                return $version;
            }
        }

        throw new InvalidArgumentException('QR payload exceeds maximum supported length (213 bytes).');
    }

    /**
     * Build interleaved data + Reed-Solomon error correction codewords.
     *
     * @param  list<int>  $bytes
     * @param  array{0: int, 1: int, 2: int, 3: int, 4: int, 5: int, 6: list<int>}  $spec
     * @return list<int>
     */
    private static function buildCodewords(array $bytes, int $version, array $spec): array
    {
        $ecPerBlock = $spec[1];
        $g1Blocks = $spec[2];
        $g1DataCw = $spec[3];
        $g2Blocks = $spec[4];
        $g2DataCw = $spec[5];
        $totalDataCw = ($g1Blocks * $g1DataCw) + ($g2Blocks * $g2DataCw);

        // Bit buffer: mode indicator (0100) + byte length + payload bytes
        $bits = [];
        self::appendBits($bits, 0b0100, 4);
        self::appendBits($bits, count($bytes), $version <= 9 ? 8 : 16);
        foreach ($bytes as $b) {
            self::appendBits($bits, $b, 8);
        }

        // Terminator (up to 4 zero bits)
        $capacityBits = $totalDataCw * 8;
        $terminatorLen = min(4, $capacityBits - count($bits));
        self::appendBits($bits, 0, $terminatorLen);

        // Pad to byte boundary
        while ((count($bits) % 8) !== 0) {
            $bits[] = 0;
        }

        $dataCodewords = [];
        $bitCount = count($bits);
        for ($i = 0; $i < $bitCount; $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $dataCodewords[] = $val;
        }

        // Pad codewords alternating 0xEC, 0x11
        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($dataCodewords) < $totalDataCw) {
            $dataCodewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // Split into RS blocks & compute EC codewords
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        $generator = self::rsGeneratorPoly($ecPerBlock);

        for ($b = 0; $b < $g1Blocks; $b++) {
            $block = array_slice($dataCodewords, $offset, $g1DataCw);
            $offset += $g1DataCw;
            $dataBlocks[] = $block;
            $ecBlocks[] = self::rsComputeRemainder($block, $generator);
        }
        for ($b = 0; $b < $g2Blocks; $b++) {
            $block = array_slice($dataCodewords, $offset, $g2DataCw);
            $offset += $g2DataCw;
            $dataBlocks[] = $block;
            $ecBlocks[] = self::rsComputeRemainder($block, $generator);
        }

        // Interleave data codewords, then EC codewords
        $result = [];
        $maxDataLen = max($g1DataCw, $g2DataCw);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $result[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $ec) {
                $result[] = $ec[$i];
            }
        }

        return $result;
    }

    /**
     * @param  list<int>  $bits
     */
    private static function appendBits(array &$bits, int $value, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    /**
     * GF(256) multiplication with primitive polynomial 0x11D.
     */
    private static function gfMultiply(int $a, int $b): int
    {
        $res = 0;
        for ($i = 7; $i >= 0; $i--) {
            $res = ($res << 1) ^ (($res >> 7) * 0x11D);
            $res ^= (($b >> $i) & 1) * $a;
        }

        return $res & 0xFF;
    }

    /**
     * Build Reed-Solomon generator polynomial of degree $degree (excluding leading 1).
     *
     * @return list<int>
     */
    private static function rsGeneratorPoly(int $degree): array
    {
        $poly = array_fill(0, $degree, 0);
        $poly[$degree - 1] = 1;
        $root = 1;

        for ($i = 0; $i < $degree; $i++) {
            for ($j = 0; $j < $degree; $j++) {
                $poly[$j] = self::gfMultiply($poly[$j], $root);
                if ($j + 1 < $degree) {
                    $poly[$j] ^= $poly[$j + 1];
                }
            }
            $root = self::gfMultiply($root, 0x02);
        }

        return $poly;
    }

    /**
     * Compute Reed-Solomon remainder codewords for a data block.
     *
     * @param  list<int>  $data
     * @param  list<int>  $generator
     * @return list<int>
     */
    private static function rsComputeRemainder(array $data, array $generator): array
    {
        $degree = count($generator);
        $rem = array_fill(0, $degree, 0);

        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($rem);
            $rem[] = 0;
            for ($i = 0; $i < $degree; $i++) {
                $rem[$i] ^= self::gfMultiply($generator[$i], $factor);
            }
        }

        return $rem;
    }

    /**
     * Draw finder, separator, timing, alignment, dark module, and reserve format/version areas.
     *
     * @param  list<int>  $alignmentCoords
     * @return array{0: list<list<bool>>, 1: list<list<bool>>}
     */
    private static function buildFunctionPatterns(int $version, int $size, array $alignmentCoords): array
    {
        $modules = array_fill(0, $size, array_fill(0, $size, false));
        $isFunction = array_fill(0, $size, array_fill(0, $size, false));

        // Timing patterns (row 6 & col 6)
        for ($i = 0; $i < $size; $i++) {
            self::setFunctionModule($modules, $isFunction, 6, $i, ($i % 2) === 0);
            self::setFunctionModule($modules, $isFunction, $i, 6, ($i % 2) === 0);
        }

        // Three 7x7 finder patterns + 1-module white separator
        self::drawFinderPattern($modules, $isFunction, 3, 3, $size);
        self::drawFinderPattern($modules, $isFunction, $size - 4, 3, $size);
        self::drawFinderPattern($modules, $isFunction, 3, $size - 4, $size);

        // Alignment patterns (5x5)
        $coordCount = count($alignmentCoords);
        for ($i = 0; $i < $coordCount; $i++) {
            for ($j = 0; $j < $coordCount; $j++) {
                $isFinderCorner = ($i === 0 && $j === 0)
                    || ($i === 0 && $j === $coordCount - 1)
                    || ($i === $coordCount - 1 && $j === 0);
                if (! $isFinderCorner) {
                    self::drawAlignmentPattern($modules, $isFunction, $alignmentCoords[$i], $alignmentCoords[$j]);
                }
            }
        }

        // Reserve format info cells & dark module
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                self::setFunctionModule($modules, $isFunction, 8, $i, false);
                self::setFunctionModule($modules, $isFunction, $i, 8, false);
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            self::setFunctionModule($modules, $isFunction, 8, $i, false);
            self::setFunctionModule($modules, $isFunction, $i, 8, false);
        }
        // Always-dark module at (x=8, y=4*V+9)
        self::setFunctionModule($modules, $isFunction, 8, ($version * 4) + 9, true);

        // Reserve version info cells (Versions >= 7)
        if ($version >= 7) {
            for ($i = 0; $i < 18; $i++) {
                $a = $size - 11 + ($i % 3);
                $b = intdiv($i, 3);
                self::setFunctionModule($modules, $isFunction, $a, $b, false);
                self::setFunctionModule($modules, $isFunction, $b, $a, false);
            }
        }

        return [$modules, $isFunction];
    }

    /**
     * @param  list<list<bool>>  $modules
     * @param  list<list<bool>>  $isFunction
     */
    private static function setFunctionModule(array &$modules, array &$isFunction, int $x, int $y, bool $isDark): void
    {
        $modules[$y][$x] = $isDark;
        $isFunction[$y][$x] = true;
    }

    /**
     * @param  list<list<bool>>  $modules
     * @param  list<list<bool>>  $isFunction
     */
    private static function drawFinderPattern(array &$modules, array &$isFunction, int $cx, int $cy, int $size): void
    {
        for ($dy = -4; $dy <= 4; $dy++) {
            for ($dx = -4; $dx <= 4; $dx++) {
                $x = $cx + $dx;
                $y = $cy + $dy;
                if ($x < 0 || $x >= $size || $y < 0 || $y >= $size) {
                    continue;
                }
                $dist = max(abs($dx), abs($dy));
                $isDark = $dist !== 2 && $dist !== 4;
                self::setFunctionModule($modules, $isFunction, $x, $y, $isDark);
            }
        }
    }

    /**
     * @param  list<list<bool>>  $modules
     * @param  list<list<bool>>  $isFunction
     */
    private static function drawAlignmentPattern(array &$modules, array &$isFunction, int $cx, int $cy): void
    {
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $dist = max(abs($dx), abs($dy));
                self::setFunctionModule($modules, $isFunction, $cx + $dx, $cy + $dy, $dist !== 1);
            }
        }
    }

    /**
     * Place interleaved codewords in standard right-to-left zig-zag column pairs.
     *
     * @param  list<list<bool>>  $modules
     * @param  list<list<bool>>  $isFunction
     * @param  list<int>  $codewords
     */
    private static function placeDataBits(array &$modules, array $isFunction, array $codewords, int $size): void
    {
        $bitIdx = 0;
        $totalBits = count($codewords) * 8;

        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $size; $vert++) {
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    $upward = ((($right + 1) & 2) === 0);
                    $y = $upward ? ($size - 1 - $vert) : $vert;
                    if (! $isFunction[$y][$x] && $bitIdx < $totalBits) {
                        $byte = $codewords[$bitIdx >> 3];
                        $modules[$y][$x] = (($byte >> (7 - ($bitIdx & 7))) & 1) !== 0;
                        $bitIdx++;
                    }
                }
            }
        }
    }

    /**
     * Apply one of the 8 ISO 18004 data masks to non-function modules.
     *
     * @param  list<list<bool>>  $baseModules
     * @param  list<list<bool>>  $isFunction
     * @return list<list<bool>>
     */
    private static function applyMask(array $baseModules, array $isFunction, int $mask, int $size): array
    {
        $out = $baseModules;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($isFunction[$y][$x]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => (($x + $y) % 2) === 0,
                    1 => ($y % 2) === 0,
                    2 => ($x % 3) === 0,
                    3 => (($x + $y) % 3) === 0,
                    4 => ((intdiv($y, 2) + intdiv($x, 3)) % 2) === 0,
                    5 => ((($x * $y) % 2) + (($x * $y) % 3)) === 0,
                    6 => ((((($x * $y) % 2) + (($x * $y) % 3)) % 2) === 0),
                    7 => ((((($x + $y) % 2) + (($x * $y) % 3)) % 2) === 0),
                    default => false,
                };
                if ($invert) {
                    $out[$y][$x] = ! $out[$y][$x];
                }
            }
        }

        return $out;
    }

    /**
     * Draw 15-bit format information copies around the finder patterns.
     *
     * @param  list<list<bool>>  $modules
     */
    private static function drawFormatBits(array &$modules, int $mask, int $size): void
    {
        $bits = self::FORMAT_INFO_M[$mask];

        // First copy (around top-left finder)
        for ($i = 0; $i <= 5; $i++) {
            $modules[$i][8] = (($bits >> $i) & 1) !== 0;
        }
        $modules[7][8] = (($bits >> 6) & 1) !== 0;
        $modules[8][8] = (($bits >> 7) & 1) !== 0;
        $modules[8][7] = (($bits >> 8) & 1) !== 0;
        for ($i = 9; $i < 15; $i++) {
            $modules[8][14 - $i] = (($bits >> $i) & 1) !== 0;
        }

        // Second copy (top-right and bottom-left finders)
        for ($i = 0; $i < 8; $i++) {
            $modules[8][$size - 1 - $i] = (($bits >> $i) & 1) !== 0;
        }
        for ($i = 8; $i < 15; $i++) {
            $modules[$size - 15 + $i][8] = (($bits >> $i) & 1) !== 0;
        }
    }

    /**
     * Draw 18-bit version info blocks for Versions 7..10.
     *
     * @param  list<list<bool>>  $modules
     */
    private static function drawVersionBits(array &$modules, int $version, int $size): void
    {
        $bits = self::VERSION_INFO[$version] ?? 0;
        for ($i = 0; $i < 18; $i++) {
            $bit = (($bits >> $i) & 1) !== 0;
            $a = $size - 11 + ($i % 3);
            $b = intdiv($i, 3);
            $modules[$b][$a] = $bit;
            $modules[$a][$b] = $bit;
        }
    }

    /**
     * Compute ISO 18004 mask penalty score (lower is better).
     *
     * @param  list<list<bool>>  $modules
     */
    private static function computePenalty(array $modules, int $size): int
    {
        $penalty = 0;

        // N1: Adjacent modules in row/column with same color (>=5 => 3 + (len - 5))
        for ($y = 0; $y < $size; $y++) {
            $runColor = $modules[$y][0];
            $runLen = 1;
            for ($x = 1; $x < $size; $x++) {
                if ($modules[$y][$x] === $runColor) {
                    $runLen++;
                    if ($runLen === 5) {
                        $penalty += 3;
                    } elseif ($runLen > 5) {
                        $penalty += 1;
                    }
                } else {
                    $runColor = $modules[$y][$x];
                    $runLen = 1;
                }
            }
        }
        for ($x = 0; $x < $size; $x++) {
            $runColor = $modules[0][$x];
            $runLen = 1;
            for ($y = 1; $y < $size; $y++) {
                if ($modules[$y][$x] === $runColor) {
                    $runLen++;
                    if ($runLen === 5) {
                        $penalty += 3;
                    } elseif ($runLen > 5) {
                        $penalty += 1;
                    }
                } else {
                    $runColor = $modules[$y][$x];
                    $runLen = 1;
                }
            }
        }

        // N2: 2x2 blocks of same color (+3 each)
        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $c = $modules[$y][$x];
                if ($c === $modules[$y][$x + 1] && $c === $modules[$y + 1][$x] && $c === $modules[$y + 1][$x + 1]) {
                    $penalty += 3;
                }
            }
        }

        // N3: Finder-like 1:1:3:1:1 patterns with 4 light modules on either side (+40 each)
        $patternA = [true, false, true, true, true, false, true, false, false, false, false];
        $patternB = [false, false, false, false, true, false, true, true, true, false, true];
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x <= $size - 11; $x++) {
                $slice = array_slice($modules[$y], $x, 11);
                if ($slice === $patternA || $slice === $patternB) {
                    $penalty += 40;
                }
            }
        }
        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y <= $size - 11; $y++) {
                $matchA = true;
                $matchB = true;
                for ($k = 0; $k < 11; $k++) {
                    if ($modules[$y + $k][$x] !== $patternA[$k]) {
                        $matchA = false;
                    }
                    if ($modules[$y + $k][$x] !== $patternB[$k]) {
                        $matchB = false;
                    }
                }
                if ($matchA || $matchB) {
                    $penalty += 40;
                }
            }
        }

        // N4: Dark module ratio deviation from 50%
        $darkCount = 0;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($modules[$y][$x]) {
                    $darkCount++;
                }
            }
        }
        $total = $size * $size;
        $k = (int) floor(abs(($darkCount * 20) - ($total * 10)) / $total);
        $penalty += $k * 10;

        return $penalty;
    }
}
