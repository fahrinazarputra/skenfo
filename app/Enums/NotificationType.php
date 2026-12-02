<?php

namespace App\Enums;

enum NotificationType: string
{
    case MateriBaru = 'materi_baru';
    case TugasBaru = 'tugas_baru';
    case PengumpulanTugas = 'pengumpulan_tugas';
}
