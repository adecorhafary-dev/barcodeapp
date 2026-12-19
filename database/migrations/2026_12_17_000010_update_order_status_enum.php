<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status VARCHAR(32) NOT NULL DEFAULT 'pending'");

        DB::table('orders')
            ->whereIn('status', ['pending', 'confirmed'])
            ->update(['status' => 'pending_payment']);
        DB::table('orders')
            ->where('status', 'preparing')
            ->update(['status' => 'processing']);

        DB::statement("ALTER TABLE orders MODIFY status ENUM(
            'pending_payment',
            'paid',
            'processing',
            'ready',
            'completed',
            'cancelled',
            'expired'
        ) NOT NULL DEFAULT 'pending_payment'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status VARCHAR(32) NOT NULL DEFAULT 'pending'");

        DB::table('orders')
            ->whereIn('status', ['pending_payment', 'paid', 'expired'])
            ->update(['status' => 'pending']);
        DB::table('orders')
            ->where('status', 'processing')
            ->update(['status' => 'preparing']);

        DB::statement("ALTER TABLE orders MODIFY status ENUM(
            'pending',
            'confirmed',
            'preparing',
            'ready',
            'completed',
            'cancelled'
        ) NOT NULL DEFAULT 'pending'");
    }
};
