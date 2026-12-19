<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Services\QrCodeService;
use Illuminate\Http\Response;

class QrCodeController extends Controller
{
    public function download(DiningTable $table, QrCodeService $qr): Response
    {
        return response($qr->svg($table), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="meja-'.$table->table_number.'.svg"',
        ]);
    }

    public function print(DiningTable $table, QrCodeService $qr): Response
    {
        return response(view('admin.qr-print', [
            'table' => $table,
            'svg' => $qr->svg($table),
        ]), 200, ['Content-Type' => 'text/html']);
    }
}
