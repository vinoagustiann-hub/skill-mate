<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function generate(string $data, string $filename): string
    {
        $path = 'qrcodes/' . $filename . '.svg';

        $qrCode = QrCode::format('svg')
            ->size(250)
            ->margin(2)
            ->generate($data);

        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }
}
