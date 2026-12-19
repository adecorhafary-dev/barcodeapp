<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('table_id')->constrained('tables')->restrictOnDelete();
            $table->string('customer_session_id', 100)->nullable();
            $table->decimal('subtotal', 12, 2)->unsigned();
            $table->decimal('discount', 12, 2)->unsigned()->default(0);
            $table->decimal('total', 12, 2)->unsigned();
            $table->enum('status', [
                'pending',
                'confirmed',
                'preparing',
                'ready',
                'completed',
                'cancelled',
            ])->default('pending');
            $table->enum('payment_status', [
                'unpaid',
                'pending',
                'paid',
                'failed',
                'refunded',
            ])->default('unpaid');
            $table->text('notes')->nullable();
            $table->timestamp('transaction_at')->useCurrent();
            $table->timestamps();

            $table->index('customer_session_id');
            $table->index(['status', 'payment_status']);
            $table->index('transaction_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
