<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\TeacherAssignment;
use App\Models\User;
use App\Support\FormatHelper;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalGuru = User::query()
            ->where('role', UserRole::Guru)
            ->where('status_aktif', true)
            ->count();

        $totalSiswa = User::query()
            ->where('role', UserRole::Siswa)
            ->where('status_aktif', true)
            ->count();

        $totalKelasAktif = SchoolClass::query()
            ->where('status_aktif', true)
            ->count();

        $latestUsers = User::query()
            ->whereIn('role', [UserRole::Guru, UserRole::Siswa])
            ->latest('created_at')
            ->limit(5)
            ->get();

        $activities = $this->buildRecentActivities();

        return view('admin.dashboard', [
            'totalGuru' => $totalGuru,
            'totalSiswa' => $totalSiswa,
            'totalKelasAktif' => $totalKelasAktif,
            'latestUsers' => $latestUsers,
            'activities' => $activities,
        ]);
    }

    /**
     * @return array<int, array{icon: string, text: string, time: string}>
     */
    private function buildRecentActivities(): array
    {
        $items = collect();

        StudentClass::query()
            ->with(['student', 'schoolClass'])
            ->latest('assigned_at')
            ->limit(3)
            ->get()
            ->each(function (StudentClass $sc) use ($items): void {
                $items->push([
                    'timestamp' => $sc->assigned_at?->timestamp ?? 0,
                    'icon' => 'user-plus',
                    'text' => "{$sc->student?->nama_lengkap} ditempatkan di kelas {$sc->schoolClass?->nama_kelas}.",
                    'time' => FormatHelper::dateTime($sc->assigned_at),
                ]);
            });

        TeacherAssignment::query()
            ->with(['teacher', 'schoolClass', 'subject'])
            ->latest('id')
            ->limit(3)
            ->get()
            ->each(function (TeacherAssignment $ta) use ($items): void {
                $items->push([
                    'timestamp' => $ta->id,
                    'icon' => 'book',
                    'text' => "{$ta->teacher?->nama_lengkap} diplot ke {$ta->subject?->nama_mapel} ({$ta->schoolClass?->nama_kelas}).",
                    'time' => 'Penugasan terbaru',
                ]);
            });

        SchoolClass::query()
            ->latest('created_at')
            ->limit(2)
            ->get()
            ->each(function (SchoolClass $class) use ($items): void {
                $items->push([
                    'timestamp' => $class->created_at?->timestamp ?? 0,
                    'icon' => 'layers',
                    'text' => "Rombel {$class->nama_kelas} TA {$class->tahun_ajaran} ".($class->status_aktif ? 'aktif' : 'nonaktif').'.',
                    'time' => FormatHelper::dateTime($class->created_at),
                ]);
            });

        return $items
            ->sortByDesc('timestamp')
            ->take(5)
            ->values()
            ->all();
    }
}
