<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 50);
            $table->string('gateway_transaction_id', 191)->nullable();
            $table->string('gateway_order_id', 191)->nullable();
            $table->enum('method', ['qris', 'cash', 'card', 'bank_transfer', 'other']);
            $table->decimal('amount', 12, 2)->unsigned();
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();

            $table->unique(
                ['gateway', 'gateway_transaction_id'],
                'payments_gateway_transaction_unique'
            );
            $table->index('gateway_order_id');
            $table->index(['gateway', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
