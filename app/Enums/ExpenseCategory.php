<?php

namespace App\Enums;

enum ExpenseCategory: string
{
    case Salaires = 'salaires';
    case Loyer = 'loyer';
    case Electricite = 'electricite';
    case Eau = 'eau';
    case Internet = 'internet';
    case Fournitures = 'fournitures';
    case Transport = 'transport';
    case Maintenance = 'maintenance';
    case Marketing = 'marketing';
    case Assurance = 'assurance';
    case Impots = 'impots';
    case Banque = 'banque';
    case Autres = 'autres';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
