<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft Tersimpan',
            self::Submitted => 'Sudah Mengumpulkan',
        };
    }
}
