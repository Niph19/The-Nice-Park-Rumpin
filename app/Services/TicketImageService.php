<?php

namespace App\Services;

use App\Models\Order;
use DomainException;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use InvalidArgumentException;
use RuntimeException;

class TicketImageService
{
    public function generate(Order $order, string $qrToken, ?string $ticketHolder = null): string
    {
        if (blank($qrToken)) {
            throw new InvalidArgumentException('The e-ticket QR token is required.');
        }

        if (! in_array($order->status, ['dibayar', 'selesai'], true)) {
            throw new DomainException('An e-ticket image can only be generated for a paid order.');
        }

        $order->loadMissing(['user', 'product', 'dailyQuota']);

        $qr = Builder::create()
            ->writer(new PngWriter)
            ->data($qrToken)
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(360)
            ->margin(12)
            ->foregroundColor(new Color(53, 107, 69))
            ->build();
        $qrImage = imagecreatefromstring($qr->getString());
        if (! $qrImage) {
            throw new RuntimeException('Could not create the e-ticket image.');
        }

        // shortcut: use Endroid's bundled font while official ticket typography is unspecified.
        $font = base_path('vendor/endroid/qr-code/assets/open_sans.ttf');
        $fields = [
            ['BOOKING CODE / KODE BOOKING', $order->booking_code],
            ['VISITOR / PENGUNJUNG', $ticketHolder ?? $order->user->name],
            ['PRODUCT / PRODUK', $order->product->name],
            ['VISIT DATE / TANGGAL KUNJUNGAN', $order->dailyQuota->visit_date->format('d/m/Y')],
            ['VISITORS / JUMLAH ORANG', (string) $order->quantity],
        ];
        $fields = array_map(fn (array $field): array => [$field[0], $this->wrapText((string) $field[1], $font, 30, 820)], $fields);
        $height = max(1600, 790 + array_sum(array_map(fn (array $field): int => 42 + count($field[1]) * 44 + 28, $fields)) + 80);
        $canvas = imagecreatetruecolor(1000, $height);

        if (! $canvas) {
            imagedestroy($qrImage);

            throw new RuntimeException('Could not create the e-ticket image.');
        }

        $paper = imagecolorallocate($canvas, 247, 245, 237);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $green = imagecolorallocate($canvas, 53, 107, 69);
        $brown = imagecolorallocate($canvas, 139, 94, 60);
        $dark = imagecolorallocate($canvas, 32, 45, 36);
        imagefill($canvas, 0, 0, $paper);
        imagefilledrectangle($canvas, 0, 0, 1000, 230, $green);
        $this->drawBrandLogo($canvas, $white);
        imagettftext($canvas, 36, 0, 220, 105, $white, $font, 'The Nice Park Rumpin');
        imagettftext($canvas, 25, 0, 220, 155, $white, $font, 'E-TICKET / TIKET ELEKTRONIK');

        imagettftext($canvas, 24, 0, 80, 305, $green, $font, 'SCAN THE QR CODE AT THE ENTRANCE');
        imagettftext($canvas, 24, 0, 80, 340, $green, $font, 'PINDAI QR DI PINTU MASUK');
        $qrSize = imagesx($qrImage);
        imagecopyresampled($canvas, $qrImage, 320, 380, 0, 0, 360, 360, $qrSize, $qrSize);

        $y = 790;
        foreach ($fields as [$label, $lines]) {
            imagettftext($canvas, 20, 0, 80, $y, $brown, $font, $label);
            $y += 42;

            foreach ($lines as $line) {
                imagettftext($canvas, 30, 0, 80, $y, $dark, $font, $line);
                $y += 44;
            }

            $y += 28;
        }

        ob_start();
        imagepng($canvas);
        $png = ob_get_clean();
        imagedestroy($qrImage);
        imagedestroy($canvas);

        if (! is_string($png)) {
            throw new RuntimeException('Could not encode the e-ticket image.');
        }

        return $png;
    }

    private function drawBrandLogo(\GdImage $canvas, int $background): void
    {
        $path = public_path('assets/brand/logo/logo.png');
        $logo = imagecreatefrompng($path);

        if (! $logo) {
            throw new RuntimeException('Could not load the official park logo.');
        }

        imagefilledrectangle($canvas, 38, 30, 188, 200, $background);
        imagecopyresampled($canvas, $logo, 48, 35, 0, 0, 130, 130, imagesx($logo), imagesy($logo));
        imagedestroy($logo);
    }

    /** @return list<string> */
    private function wrapText(string $text, string $font, int $size, int $maxWidth): array
    {
        $lines = [];
        $line = '';

        foreach (preg_split('/\s+/u', trim($text)) ?: [] as $word) {
            $segments = [];
            $segment = '';

            foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $character) {
                $candidate = $segment.$character;
                $bounds = imagettfbbox($size, 0, $font, $candidate);

                if ($segment !== '' && ($bounds[2] - $bounds[0]) > $maxWidth) {
                    $segments[] = $segment;
                    $segment = $character;
                } else {
                    $segment = $candidate;
                }
            }

            if ($segment !== '') {
                $segments[] = $segment;
            }

            foreach ($segments as $segment) {
                $candidate = $line === '' ? $segment : $line.' '.$segment;
                $bounds = imagettfbbox($size, 0, $font, $candidate);

                if ($line !== '' && ($bounds[2] - $bounds[0]) > $maxWidth) {
                    $lines[] = $line;
                    $line = $segment;
                } else {
                    $line = $candidate;
                }
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines;
    }
}
