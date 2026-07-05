<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Especes = 'especes';
    case Virement = 'virement';
    case Cheque = 'cheque';
    case Carte = 'carte';

    public function label(): string
    {
        return match ($this) {
            self::Especes => 'Especes',
            self::Virement => 'Virement',
            self::Cheque => 'Cheque',
            self::Carte => 'Carte',
        };
    }
}
