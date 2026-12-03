<?php

namespace App\Services;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/** Pembuatan gambar QR Code untuk e-ticket (FR-047). */
class QRCodeService
{
    /** Kembalikan data URI PNG (base64) dari isi QR. */
    public function dataUri(string $content, int $scale = 8): string
    {
        $options = new QROptions([
            'outputType'   => QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => true,
            'scale'        => $scale,
            'quietzoneSize'=> 2,
            'eccLevel'     => \chillerlan\QRCode\Common\EccLevel::M,
        ]);

        return (new QRCode($options))->render($content);
    }
}
