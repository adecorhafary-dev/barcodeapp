<?php

namespace App\Services;

use App\Models\DiningTable;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function svg(DiningTable $table): string
    {
        $url = route('table.scan', ['token' => $table->qr_token], true);
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'svgUsePath' => true,
            'scale' => 8,
            'margin' => 2,
        ]);

        $rendered = (new QRCode($options))->render($url);
        $prefix = 'data:image/svg+xml;base64,';

        if (str_starts_with($rendered, $prefix)) {
            return base64_decode(substr($rendered, strlen($prefix)), true) ?: '';
        }

        return $rendered;
    }
}
