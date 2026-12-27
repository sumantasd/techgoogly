<?php

namespace App\Services\Finance;

class PdfIconRenderer
{
    /**
     * Render a unified set of crisp anti-aliased PNG data-URI icons for DomPDF.
     */
    public function getIconSet(): array
    {
        $navy = [11, 31, 58];
        $orange = [244, 81, 30];
        $white = [255, 255, 255];

        return [
            'doc_orange' => $this->drawIcon(64, $orange, function ($im, $c, $s) {
                $this->thickRect($im, 14, 8, 50, 56, $c, 4);
                $this->thickLine($im, 22, 22, 42, 22, $c, 4);
                $this->thickLine($im, 22, 33, 42, 33, $c, 4);
                $this->thickLine($im, 22, 44, 34, 44, $c, 4);
            }),
            'target_orange' => $this->drawIcon(64, $orange, function ($im, $c, $s) {
                $this->thickCircle($im, 32, 32, 24, $c, 4);
                $this->thickCircle($im, 32, 32, 14, $c, 4);
                imagefilledellipse($im, 32, 32, 10, 10, $c);
            }),
            'user_white' => $this->drawIcon(48, $white, function ($im, $c) {
                $this->thickCircle($im, 24, 15, 7, $c, 3);
                imagearc($im, 24, 42, 28, 22, 180, 360, $c);
                imagearc($im, 24, 43, 28, 22, 180, 360, $c);
                imagearc($im, 24, 44, 28, 22, 180, 360, $c);
            }),
            'layers_white' => $this->drawIcon(48, $white, function ($im, $c) {
                $this->thickLine($im, 24, 8, 40, 16, $c, 3);
                $this->thickLine($im, 40, 16, 24, 24, $c, 3);
                $this->thickLine($im, 24, 24, 8, 16, $c, 3);
                $this->thickLine($im, 8, 16, 24, 8, $c, 3);
                $this->thickLine($im, 8, 24, 24, 32, $c, 3);
                $this->thickLine($im, 24, 32, 40, 24, $c, 3);
                $this->thickLine($im, 8, 32, 24, 40, $c, 3);
                $this->thickLine($im, 24, 40, 40, 32, $c, 3);
            }),
            'mail_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickRect($im, 6, 10, 42, 38, $c, 3);
                $this->thickLine($im, 7, 13, 24, 26, $c, 3);
                $this->thickLine($im, 41, 13, 24, 26, $c, 3);
            }),
            'phone_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickRect($im, 14, 6, 34, 42, $c, 3);
                $this->thickLine($im, 20, 37, 28, 37, $c, 3);
            }),
            'pin_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickCircle($im, 24, 18, 10, $c, 3);
                imagefilledellipse($im, 24, 18, 6, 6, $c);
                $this->thickLine($im, 16, 25, 24, 41, $c, 3);
                $this->thickLine($im, 32, 25, 24, 41, $c, 3);
            }),
            'cal_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickRect($im, 8, 10, 40, 40, $c, 3);
                $this->thickLine($im, 8, 20, 40, 20, $c, 3);
                $this->thickLine($im, 16, 6, 16, 13, $c, 3);
                $this->thickLine($im, 32, 6, 32, 13, $c, 3);
            }),
            'tag_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickLine($im, 10, 10, 24, 10, $c, 3);
                $this->thickLine($im, 10, 10, 10, 24, $c, 3);
                $this->thickLine($im, 24, 10, 39, 25, $c, 3);
                $this->thickLine($im, 10, 24, 25, 39, $c, 3);
                $this->thickLine($im, 39, 25, 25, 39, $c, 3);
                imagefilledellipse($im, 17, 17, 5, 5, $c);
            }),
            'coin_navy' => $this->drawIcon(48, $navy, function ($im, $c) {
                $this->thickCircle($im, 24, 24, 16, $c, 3);
                $this->thickLine($im, 18, 18, 30, 18, $c, 3);
                $this->thickLine($im, 18, 24, 29, 24, $c, 3);
                $this->thickLine($im, 24, 18, 24, 34, $c, 3);
            }),
            'checklist_orange' => $this->drawIcon(48, $orange, function ($im, $c) {
                $this->thickRect($im, 9, 6, 39, 42, $c, 3);
                $this->thickLine($im, 16, 17, 32, 17, $c, 3);
                $this->thickLine($im, 16, 25, 32, 25, $c, 3);
                $this->thickLine($im, 16, 33, 27, 33, $c, 3);
            }),
            'accept_orange' => $this->drawIcon(48, $orange, function ($im, $c) {
                $this->thickCircle($im, 24, 24, 16, $c, 3);
                $this->thickLine($im, 16, 25, 22, 31, $c, 3);
                $this->thickLine($im, 22, 31, 33, 18, $c, 3);
            }),
            'award_orange' => $this->drawIcon(48, $orange, function ($im, $c) {
                $this->thickCircle($im, 24, 18, 11, $c, 3);
                $this->thickLine($im, 18, 28, 15, 42, $c, 3);
                $this->thickLine($im, 30, 28, 33, 42, $c, 3);
                $this->thickLine($im, 15, 42, 24, 36, $c, 3);
                $this->thickLine($im, 33, 42, 24, 36, $c, 3);
            }),
            'arch_graphic' => $this->drawArchGraphic(),
        ];
    }

    private function drawIcon(int $size, array $rgb, callable $painter): string
    {
        $im = imagecreatetruecolor($size, $size);
        imagesavealpha($im, true);
        imagealphablending($im, false);
        $transparent = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $transparent);
        imagealphablending($im, true);

        $color = imagecolorallocate($im, $rgb[0], $rgb[1], $rgb[2]);
        $painter($im, $color, $size);

        ob_start();
        imagepng($im);
        $raw = ob_get_clean();
        imagedestroy($im);

        return 'data:image/png;base64,' . base64_encode($raw);
    }

    private function thickLine($im, int $x1, int $y1, int $x2, int $y2, int $color, int $thickness = 3): void
    {
        imagesetthickness($im, $thickness);
        imageline($im, $x1, $y1, $x2, $y2, $color);
    }

    private function thickRect($im, int $x1, int $y1, int $x2, int $y2, int $color, int $thickness = 3): void
    {
        imagesetthickness($im, $thickness);
        imagerectangle($im, $x1, $y1, $x2, $y2, $color);
    }

    private function thickCircle($im, int $cx, int $cy, int $r, int $color, int $thickness = 3): void
    {
        for ($i = 0; $i < $thickness; $i++) {
            imageellipse($im, $cx, $cy, ($r * 2) - $i, ($r * 2) - $i, $color);
        }
    }

    private function drawArchGraphic(): string
    {
        $w = 360;
        $h = 110;
        $im = imagecreatetruecolor($w, $h);
        imagesavealpha($im, true);
        imagealphablending($im, false);
        $transparent = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $transparent);
        imagealphablending($im, true);

        $orange = imagecolorallocate($im, 244, 81, 30);
        $ice = imagecolorallocate($im, 238, 244, 252);
        $navy = imagecolorallocate($im, 11, 31, 58);
        $blueMid = imagecolorallocate($im, 26, 67, 122);
        $blueLight = imagecolorallocate($im, 147, 197, 253);

        // Soft ice-blue right panel
        imagefilledpolygon($im, [72, 0, $w, 0, $w, $h, 36, $h], 4, $ice);
        // Diagonal orange slash
        imagefilledpolygon($im, [40, 0, 66, 0, 30, $h, 4, $h], 4, $orange);
        // Architectural building facets
        imagefilledpolygon($im, [132, $h, 246, 16, 246, $h], 3, $blueMid);
        imagefilledpolygon($im, [246, 16, 354, 48, 354, $h, 246, $h], 4, $navy);

        imagesetthickness($im, 2);
        imageline($im, 160, 88, 246, 34, $blueLight);
        imageline($im, 185, 102, 246, 62, $blueLight);
        imageline($im, 246, 34, 344, 62, $blueLight);
        imageline($im, 246, 62, 344, 86, $blueLight);

        ob_start();
        imagepng($im);
        $raw = ob_get_clean();
        imagedestroy($im);

        return 'data:image/png;base64,' . base64_encode($raw);
    }
}
