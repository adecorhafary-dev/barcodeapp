<?php

namespace App\Enums;

enum PaymentNotificationStatus: string
{
    case Received = 'received';
    case Processed = 'processed';
    case Ignored = 'ignored';
    case Failed = 'failed';
}
