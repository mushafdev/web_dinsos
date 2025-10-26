<?php

namespace App\Enums;

enum HotsEnum: string
{
    case C4 = 'C4';
    case C5 = 'C5';
    case C6 = 'C6';

    public function label(): string
    {
        return match($this) {
            self::C4 => 'Analisis',
            self::C5 => 'Evaluasi',
            self::C6 => 'Menciptakan',
        };
    }
}
