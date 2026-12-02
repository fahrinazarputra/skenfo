<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherPlottingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $classFilter = $request->integer('class_id');

        $assignments = TeacherAssignment::query()
            ->with(['teacher', 'schoolClass', 'subject'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->whereHas('teacher', fn ($tq) => $tq->where('nama_lengkap', 'like', "%{$search}%"))
                        ->orWhereHas('subject', fn ($sq) => $sq->where('nama_mapel', 'like', "%{$search}%"));
                });
            })
            ->when($classFilter > 0, fn ($query) => $query->where('class_id', $classFilter))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $classes = SchoolClass::query()
            ->where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $teachers = User::query()
            ->where('role', UserRole::Guru)
            ->where('status_aktif', true)
            ->orderBy('nama_lengkap')
            ->get();

        $subjects = Subject::query()
            ->orderBy('nama_mapel')
            ->get();

        return view('admin.plotting-guru.index', [
            'assignments' => $assignments,
            'classes' => $classes,
            'teachers' => $teachers,
            'subjects' => $subjects,
            'search' => $search,
            'classFilter' => $classFilter,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
        ], [
            'class_id.required' => 'Kelas wajib dipilih.',
            'teacher_id.required' => 'Guru pengampu wajib dipilih.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
        ]);

        $teacher = User::query()
            ->where('id', $validated['teacher_id'])
            ->where('role', UserRole::Guru)
            ->first();

        if (! $teacher) {
            return back()->withErrors(['teacher_id' => 'Pengguna yang dipilih bukan guru.']);
        }

        $exists = TeacherAssignment::query()
            ->where('teacher_id', $validated['teacher_id'])
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Penugasan guru, kelas, dan mata pelajaran tersebut sudah ada.');
        }

        TeacherAssignment::create($validated);

        return redirect()->route('admin.plotting-guru.index')
            ->with('success', 'Penugasan guru dan mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, TeacherAssignment $teacherAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
        ]);

        $exists = TeacherAssignment::query()
            ->where('teacher_id', $validated['teacher_id'])
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('id', '!=', $teacherAssignment->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Penugasan guru, kelas, dan mata pelajaran tersebut sudah terdaftar.');
        }

        $teacherAssignment->update($validated);

        return redirect()->route('admin.plotting-guru.index')
            ->with('success', 'Penugasan guru berhasil diperbarui.');
    }

    public function destroy(TeacherAssignment $teacherAssignment): RedirectResponse
    {
        $teacherAssignment->delete();

        return redirect()->route('admin.plotting-guru.index')
            ->with('success', 'Penugasan guru berhasil dihapus.');
    }

    public function storeSubject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_mapel' => ['nullable', 'string', 'max:20', 'unique:subjects,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.plotting-guru.index')
            ->with('success', 'Mata pelajaran baru berhasil ditambahkan.');
    }
}
