<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentPlottingController extends Controller
{
    public function index(Request $request): View
    {
        $allClasses = SchoolClass::query()
            ->withCount('studentClasses')
            ->where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $selectedClassId = $request->integer('class_id');
        $selectedClass = $selectedClassId
            ? $allClasses->firstWhere('id', $selectedClassId)
            : null;

        $selectedTingkat = (string) $request->string('tingkat');
        if ($selectedClass) {
            $selectedTingkat = $selectedClass->tingkat->value;
        } elseif (! in_array($selectedTingkat, ['X', 'XI', 'XII'], true)) {
            $selectedTingkat = $allClasses->first()?->tingkat->value ?? 'X';
        }

        $classesInTingkat = $allClasses->filter(
            fn (SchoolClass $class): bool => $class->tingkat->value === $selectedTingkat
        )->values();

        if (! $selectedClass) {
            $selectedClass = $classesInTingkat->first() ?? $allClasses->first();
        }

        $search = trim((string) $request->string('search'));
        $placementFilter = (string) $request->string('placement');

        $students = User::query()
            ->with('studentClass.schoolClass')
            ->where('role', UserRole::Siswa)
            ->where('status_aktif', true)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nis_nip', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($placementFilter === 'unassigned', fn ($query) => $query->whereDoesntHave('studentClass'))
            ->when($placementFilter === 'assigned', fn ($query) => $query->whereHas('studentClass'))
            ->orderBy('nama_lengkap')
            ->get();

        $enrolledStudents = $selectedClass
            ? StudentClass::query()
                ->with('student')
                ->where('class_id', $selectedClass->id)
                ->orderBy('assigned_at')
                ->get()
            : collect();

        return view('admin.plotting-siswa.index', [
            'allClasses' => $allClasses,
            'classesInTingkat' => $classesInTingkat,
            'selectedTingkat' => $selectedTingkat,
            'selectedClass' => $selectedClass,
            'students' => $students,
            'enrolledStudents' => $enrolledStudents,
            'search' => $search,
            'placementFilter' => $placementFilter,
        ]);
    }

    public function assign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:users,id'],
        ], [
            'class_id.required' => 'Kelas tujuan wajib dipilih.',
            'student_ids.required' => 'Pilih minimal satu siswa untuk dimasukkan ke kelas.',
            'student_ids.min' => 'Pilih minimal satu siswa untuk dimasukkan ke kelas.',
        ]);

        $validStudentIds = User::query()
            ->whereIn('id', $validated['student_ids'])
            ->where('role', UserRole::Siswa)
            ->pluck('id');

        DB::transaction(function () use ($validStudentIds, $validated): void {
            foreach ($validStudentIds as $studentId) {
                StudentClass::updateOrCreate(
                    ['student_id' => $studentId],
                    [
                        'class_id' => $validated['class_id'],
                        'assigned_at' => now(),
                    ]
                );
            }
        });

        return redirect()->route('admin.plotting-siswa.index', ['class_id' => $validated['class_id']])
            ->with('success', $validStudentIds->count().' siswa berhasil ditempatkan ke kelas.');
    }

    public function remove(StudentClass $studentClass): RedirectResponse
    {
        $classId = $studentClass->class_id;
        $studentClass->delete();

        return redirect()->route('admin.plotting-siswa.index', ['class_id' => $classId])
            ->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }
}
