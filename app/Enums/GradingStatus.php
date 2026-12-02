<?php

namespace App\Enums;

enum GradingStatus: string
{
    case Pending = 'pending';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Penilaian',
            self::Graded => 'Sudah Dinilai',
        };
    }
}
