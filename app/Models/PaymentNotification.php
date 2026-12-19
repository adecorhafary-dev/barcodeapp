<?php

namespace App\Models;

use App\Enums\PaymentNotificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_id',
        'payment_id',
        'gateway',
        'transaction_reference',
        'status',
        'received_at',
        'processed_at',
        'payload',
        'error_message',
    ];

    protected $casts = [
        'status' => PaymentNotificationStatus::class,
        'received_at' => 'datetime',
        'processed_at' => 'datetime',
        'payload' => 'json',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
