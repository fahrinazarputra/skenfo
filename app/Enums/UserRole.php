<?php

namespace App\Enums;

enum UserRole: string
{
    case AdminTu = 'admin_tu';
    case Guru = 'guru';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::AdminTu => 'Admin TU',
            self::Guru => 'Guru',
            self::Siswa => 'Siswa',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::AdminTu => 'admin.dashboard',
            self::Guru => 'guru.dashboard',
            self::Siswa => 'siswa.dashboard',
        };
    }
}
