<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Paid = 'paid';
    case Partial = 'partial';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Brouillon',
            self::Sent => 'Envoyee',
            self::Paid => 'Payee',
            self::Partial => 'Partielle',
            self::Overdue => 'En retard',
            self::Cancelled => 'Annulee',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Paid => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Sent, self::Partial => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::Overdue => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Cancelled => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            self::Draft => 'bg-gray-50 text-gray-700 ring-gray-600/20',
        };
    }
}
