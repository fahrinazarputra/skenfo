<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\StudentClass;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $search = trim((string) $request->string('search'));
        $subjectFilter = $request->integer('subject_id');

        $allTeacherSubjects = TeacherAssignment::query()
            ->with('subject')
            ->where('teacher_id', $teacher->id)
            ->get()
            ->pluck('subject')
            ->unique('id')
            ->sortBy('nama_mapel')
            ->values();

        $classes = TeacherAssignment::query()
            ->with(['schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'subject'])
            ->withCount(['materials', 'assignments'])
            ->where('teacher_id', $teacher->id)
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('schoolClass', fn ($q) => $q->where('nama_kelas', 'like', "%{$search}%"));
            })
            ->when($subjectFilter > 0, fn ($query) => $query->where('subject_id', $subjectFilter))
            ->orderBy('id')
            ->get();

        return view('guru.classes.index', [
            'classes' => $classes,
            'subjects' => $allTeacherSubjects,
            'search' => $search,
            'subjectFilter' => $subjectFilter,
        ]);
    }

    public function show(Request $request, TeacherAssignment $teacherAssignment): View
    {
        if ($teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $tab = (string) $request->string('tab', 'siswa');
        if (! in_array($tab, ['siswa', 'materi', 'tugas'], true)) {
            $tab = 'siswa';
        }

        $teacherAssignment->load([
            'schoolClass',
            'subject',
            'teacher',
            'materials' => fn ($q) => $q->orderByDesc('id'),
            'assignments' => fn ($q) => $q->withCount([
                'submissions as submitted_count' => fn ($sq) => $sq->where('status_kumpul', 'submitted'),
            ])->orderByDesc('id'),
        ]);

        $students = StudentClass::query()
            ->with('student')
            ->where('class_id', $teacherAssignment->class_id)
            ->get()
            ->sortBy(fn (StudentClass $sc): string => $sc->student?->nama_lengkap ?? '')
            ->values();

        return view('guru.classes.show', [
            'teacherAssignment' => $teacherAssignment,
            'students' => $students,
            'tab' => $tab,
        ]);
    }
}
