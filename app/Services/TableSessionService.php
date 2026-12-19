<?php

namespace App\Services;

use App\Models\DiningTable;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TableSessionService
{
    private const TABLE_KEY = 'kedai_iteng.table_id';
    private const TOKEN_KEY = 'kedai_iteng.table_token';

    public function resolve(string $token): DiningTable
    {
        $table = DiningTable::query()
            ->active()
            ->where('qr_token', $token)
            ->first();

        if (! $table) {
            throw new NotFoundHttpException('Token meja tidak valid atau meja tidak aktif.');
        }

        Session::put(self::TABLE_KEY, $table->id);
        Session::put(self::TOKEN_KEY, $table->qr_token);
        Session::put('kedai_iteng.customer_session_id', (string) Session::getId());

        return $table;
    }

    public function current(): ?DiningTable
    {
        $id = Session::get(self::TABLE_KEY);

        if (! $id) {
            return null;
        }

        return DiningTable::query()->active()->find($id);
    }

    public function requireCurrent(): DiningTable
    {
        return $this->current() ?? throw new NotFoundHttpException('Silakan scan QR Code meja terlebih dahulu.');
    }

    public function clear(): void
    {
        Session::forget([self::TABLE_KEY, self::TOKEN_KEY, 'kedai_iteng.customer_session_id']);
    }
}
