<?php

namespace App\Http\Controllers\Guru;

use App\Enums\GradingStatus;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\StudentClass;
use App\Models\Submission;
use App\Models\TeacherAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradingController extends Controller
{
    /**
     * Tahap 1 — Pilih Kelas.
     */
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $search = trim((string) $request->string('search'));

        $teacherAssignments = TeacherAssignment::query()
            ->with(['schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'subject'])
            ->withCount('assignments')
            ->where('teacher_id', $teacher->id)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->whereHas('schoolClass', fn ($cq) => $cq->where('nama_kelas', 'like', "%{$search}%"))
                        ->orWhereHas('subject', fn ($sq) => $sq->where('nama_mapel', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        $pendingCounts = Submission::query()
            ->selectRaw('assignments.assignment_id as ta_id, count(*) as total')
            ->join('assignments', 'assignments.id', '=', 'submissions.task_id')
            ->whereIn('assignments.assignment_id', $teacherAssignments->pluck('id'))
            ->where('submissions.status_kumpul', SubmissionStatus::Submitted->value)
            ->where('submissions.status_nilai', GradingStatus::Pending->value)
            ->groupBy('assignments.assignment_id')
            ->pluck('total', 'ta_id');

        return view('guru.grading.index', [
            'teacherAssignments' => $teacherAssignments,
            'pendingCounts' => $pendingCounts,
            'search' => $search,
        ]);
    }

    /**
     * Tahap 2 — Daftar Tugas Kelas.
     */
    public function tasks(Request $request, TeacherAssignment $teacherAssignment): View
    {
        if ($teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $search = trim((string) $request->string('search'));
        $statusFilter = (string) $request->string('status');

        $teacherAssignment->load(['schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'subject']);

        $tasks = Assignment::query()
            ->where('assignment_id', $teacherAssignment->id)
            ->withCount([
                'submissions as submitted_count' => fn ($q) => $q->where('status_kumpul', SubmissionStatus::Submitted),
                'submissions as pending_count' => fn ($q) => $q
                    ->where('status_kumpul', SubmissionStatus::Submitted)
                    ->where('status_nilai', GradingStatus::Pending),
            ])
            ->when($search !== '', fn ($q) => $q->where('judul', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->get()
            ->when($statusFilter === 'pending', fn ($c) => $c->filter(fn (Assignment $a): bool => $a->pending_count > 0))
            ->when($statusFilter === 'graded', fn ($c) => $c->filter(fn (Assignment $a): bool => $a->pending_count === 0))
            ->values();

        return view('guru.grading.tasks', [
            'teacherAssignment' => $teacherAssignment,
            'tasks' => $tasks,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Tahap 3 — Koreksi & Nilai Siswa.
     */
    public function submissions(Request $request, TeacherAssignment $teacherAssignment, Assignment $assignment): View
    {
        if ($teacherAssignment->teacher_id !== $request->user()->id || $assignment->assignment_id !== $teacherAssignment->id) {
            abort(403);
        }

        $teacherAssignment->load(['schoolClass', 'subject']);

        $search = trim((string) $request->string('search'));
        $statusFilter = (string) $request->string('status');

        $submissionsByStudent = $assignment->submissions()->get()->keyBy('student_id');

        $rows = StudentClass::query()
            ->with('student')
            ->where('class_id', $teacherAssignment->class_id)
            ->get()
            ->map(function (StudentClass $sc) use ($submissionsByStudent): array {
                $submission = $submissionsByStudent->get($sc->student_id);
                $isSubmitted = $submission && $submission->status_kumpul === SubmissionStatus::Submitted;
                $isGraded = $isSubmitted && $submission->status_nilai === GradingStatus::Graded;

                return [
                    'student' => $sc->student,
                    'submission' => $submission,
                    'is_submitted' => $isSubmitted,
                    'is_graded' => $isGraded,
                ];
            })
            ->sortBy(fn (array $row): string => $row['student']?->nama_lengkap ?? '')
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(function (array $row) use ($needle): bool {
                    $name = mb_strtolower($row['student']?->nama_lengkap ?? '');
                    $nis = mb_strtolower($row['student']?->nis_nip ?? '');

                    return str_contains($name, $needle) || str_contains($nis, $needle);
                });
            })
            ->when($statusFilter === 'pending', fn ($c) => $c->filter(fn (array $r): bool => $r['is_submitted'] && ! $r['is_graded']))
            ->when($statusFilter === 'graded', fn ($c) => $c->filter(fn (array $r): bool => $r['is_graded']))
            ->when($statusFilter === 'not_submitted', fn ($c) => $c->filter(fn (array $r): bool => ! $r['is_submitted']))
            ->values();

        return view('guru.grading.submissions', [
            'teacherAssignment' => $teacherAssignment,
            'assignment' => $assignment,
            'rows' => $rows,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $submission->load('assignment.teacherAssignment');

        if ($submission->assignment->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        if ($submission->status_kumpul !== SubmissionStatus::Submitted) {
            return back()->with('error', 'Siswa belum mengumpulkan tugas ini.');
        }

        $validated = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan_guru' => ['nullable', 'string', 'max:2000'],
        ], [
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.integer' => 'Nilai harus berupa bilangan bulat.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
        ]);

        $submission->update([
            'nilai' => $validated['nilai'],
            'catatan_guru' => $validated['catatan_guru'] ?? null,
            'status_nilai' => GradingStatus::Graded,
        ]);

        return back()->with('success', 'Penilaian siswa berhasil disimpan.');
    }
}
