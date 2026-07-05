<?php

namespace App\Enums;

enum CompanyType: string
{
    case Individual = 'individual';
    case Company = 'company';

    public function label(): string
    {
        return match ($this) {
            self::Individual => 'Auto entrepreneur',
            self::Company => 'Entreprise',
        };
    }
}
