<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Qris = 'qris';
    case Cash = 'cash';
    case Card = 'card';
    case BankTransfer = 'bank_transfer';
    case Other = 'other';
}
