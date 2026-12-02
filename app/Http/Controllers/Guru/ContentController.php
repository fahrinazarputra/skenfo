<?php

namespace App\Http\Controllers\Guru;

use App\Enums\ContentStatus;
use App\Enums\NotificationType;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Notification;
use App\Models\StudentClass;
use App\Models\TeacherAssignment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $tab = (string) $request->string('tab', 'materi');
        if (! in_array($tab, ['materi', 'tugas'], true)) {
            $tab = 'materi';
        }

        $materials = Material::query()
            ->with(['teacherAssignment.schoolClass', 'teacherAssignment.subject'])
            ->whereHas('teacherAssignment', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->orderByDesc('id')
            ->get();

        $assignments = Assignment::query()
            ->with(['teacherAssignment.schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'teacherAssignment.subject'])
            ->withCount([
                'submissions as submitted_count' => fn ($q) => $q->where('status_kumpul', SubmissionStatus::Submitted),
            ])
            ->whereHas('teacherAssignment', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->orderByDesc('id')
            ->get();

        return view('guru.content.index', [
            'tab' => $tab,
            'materials' => $materials,
            'assignments' => $assignments,
        ]);
    }

    public function createMaterial(Request $request): View
    {
        $teacherAssignments = $this->getTeacherAssignments($request->user()->id);
        $selectedAssignmentId = $request->integer('assignment_id') ?: $teacherAssignments->first()?->id;

        return view('guru.materials.form', [
            'teacherAssignments' => $teacherAssignments,
            'selectedAssignmentId' => $selectedAssignmentId,
            'material' => null,
        ]);
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'assignment_id' => ['required', 'exists:teacher_assignments,id'],
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:25600'],
            'link_eksternal' => ['nullable', 'url', 'max:255'],
            'action' => ['required', 'in:draft,publish'],
        ], [
            'assignment_id.required' => 'Kelas tujuan wajib dipilih.',
            'judul.required' => 'Judul materi wajib diisi.',
            'file.mimes' => 'Format file harus PDF, DOCX, PPTX, atau ZIP.',
            'file.max' => 'Ukuran file maksimal 25 MB.',
            'link_eksternal.url' => 'Format tautan materi tidak valid.',
        ]);

        $teacherAssignment = TeacherAssignment::query()
            ->with(['schoolClass', 'subject'])
            ->where('id', $validated['assignment_id'])
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('materials', 'local')
            : null;

        $isPublish = $validated['action'] === 'publish';

        $material = Material::create([
            'assignment_id' => $teacherAssignment->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_path' => $filePath,
            'link_eksternal' => $validated['link_eksternal'] ?? null,
            'status' => $isPublish ? ContentStatus::Published : ContentStatus::Draft,
            'published_at' => $isPublish ? now() : null,
        ]);

        if ($isPublish) {
            $this->notifyClassStudents(
                $teacherAssignment,
                NotificationType::MateriBaru,
                "Materi Baru: {$material->judul}",
                "{$request->user()->nama_lengkap} membagikan materi {$teacherAssignment->subject->nama_mapel}.",
                route('siswa.dashboard')
            );
        }

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $teacherAssignment->id, 'tab' => 'materi'])
            ->with('success', $isPublish ? 'Materi berhasil dipublikasikan ke kelas.' : 'Materi disimpan sebagai draft.');
    }

    public function editMaterial(Request $request, Material $material): View
    {
        $material->load('teacherAssignment');
        if ($material->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        return view('guru.materials.form', [
            'teacherAssignments' => $this->getTeacherAssignments($request->user()->id),
            'selectedAssignmentId' => $material->assignment_id,
            'material' => $material,
        ]);
    }

    public function updateMaterial(Request $request, Material $material): RedirectResponse
    {
        $material->load('teacherAssignment');
        if ($material->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'assignment_id' => ['required', 'exists:teacher_assignments,id'],
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:25600'],
            'remove_file' => ['nullable', 'boolean'],
            'link_eksternal' => ['nullable', 'url', 'max:255'],
            'action' => ['required', 'in:draft,publish'],
        ]);

        $teacherAssignment = TeacherAssignment::query()
            ->with(['schoolClass', 'subject'])
            ->where('id', $validated['assignment_id'])
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $filePath = $material->file_path;
        if ($request->boolean('remove_file') && $filePath) {
            Storage::disk('local')->delete($filePath);
            $filePath = null;
        }
        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }
            $filePath = $request->file('file')->store('materials', 'local');
        }

        $wasDraft = $material->status === ContentStatus::Draft;
        $isPublish = $validated['action'] === 'publish';

        $material->update([
            'assignment_id' => $teacherAssignment->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_path' => $filePath,
            'link_eksternal' => $validated['link_eksternal'] ?? null,
            'status' => $isPublish ? ContentStatus::Published : ContentStatus::Draft,
            'published_at' => $isPublish ? ($material->published_at ?? now()) : null,
        ]);

        if ($wasDraft && $isPublish) {
            $this->notifyClassStudents(
                $teacherAssignment,
                NotificationType::MateriBaru,
                "Materi Baru: {$material->judul}",
                "{$request->user()->nama_lengkap} membagikan materi {$teacherAssignment->subject->nama_mapel}.",
                route('siswa.dashboard')
            );
        }

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $teacherAssignment->id, 'tab' => 'materi'])
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroyMaterial(Request $request, Material $material): RedirectResponse
    {
        $material->load('teacherAssignment');
        if ($material->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $assignmentId = $material->assignment_id;
        if ($material->file_path) {
            Storage::disk('local')->delete($material->file_path);
        }
        $material->delete();

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $assignmentId, 'tab' => 'materi'])
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function createAssignment(Request $request): View
    {
        $teacherAssignments = $this->getTeacherAssignments($request->user()->id);
        $selectedAssignmentId = $request->integer('assignment_id') ?: $teacherAssignments->first()?->id;

        return view('guru.assignments.form', [
            'teacherAssignments' => $teacherAssignments,
            'selectedAssignmentId' => $selectedAssignmentId,
            'assignment' => null,
        ]);
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'assignment_id' => ['required', 'exists:teacher_assignments,id'],
            'judul' => ['required', 'string', 'max:200'],
            'instruksi' => ['nullable', 'string'],
            'deadline_date' => ['required', 'date'],
            'deadline_time' => ['required', 'date_format:H:i'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:25600'],
            'link_referensi' => ['nullable', 'url', 'max:255'],
            'action' => ['required', 'in:draft,publish'],
        ], [
            'assignment_id.required' => 'Kelas tujuan wajib dipilih.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'deadline_date.required' => 'Tanggal deadline wajib diisi.',
            'deadline_time.required' => 'Jam deadline wajib diisi.',
            'file.mimes' => 'Format file harus PDF, DOCX, PPTX, atau ZIP.',
            'file.max' => 'Ukuran file maksimal 25 MB.',
            'link_referensi.url' => 'Format link referensi tidak valid.',
        ]);

        $teacherAssignment = TeacherAssignment::query()
            ->with(['schoolClass', 'subject'])
            ->where('id', $validated['assignment_id'])
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $deadlineAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['deadline_date'].' '.$validated['deadline_time'],
            'Asia/Jakarta'
        );

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('assignments', 'local')
            : null;

        $isPublish = $validated['action'] === 'publish';

        $assignment = Assignment::create([
            'assignment_id' => $teacherAssignment->id,
            'judul' => $validated['judul'],
            'instruksi' => $validated['instruksi'] ?? null,
            'file_path' => $filePath,
            'link_referensi' => $validated['link_referensi'] ?? null,
            'deadline_at' => $deadlineAt,
            'status' => $isPublish ? ContentStatus::Published : ContentStatus::Draft,
        ]);

        if ($isPublish) {
            $this->notifyClassStudents(
                $teacherAssignment,
                NotificationType::TugasBaru,
                "Tugas Baru: {$assignment->judul}",
                "{$request->user()->nama_lengkap} membuat tugas baru untuk {$teacherAssignment->subject->nama_mapel}.",
                route('siswa.assignments.show', $assignment)
            );
        }

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $teacherAssignment->id, 'tab' => 'tugas'])
            ->with('success', $isPublish ? 'Tugas berhasil dipublikasikan ke siswa.' : 'Tugas disimpan sebagai draft.');
    }

    public function editAssignment(Request $request, Assignment $assignment): View
    {
        $assignment->load('teacherAssignment');
        if ($assignment->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        return view('guru.assignments.form', [
            'teacherAssignments' => $this->getTeacherAssignments($request->user()->id),
            'selectedAssignmentId' => $assignment->assignment_id,
            'assignment' => $assignment,
        ]);
    }

    public function updateAssignment(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment->load('teacherAssignment');
        if ($assignment->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'assignment_id' => ['required', 'exists:teacher_assignments,id'],
            'judul' => ['required', 'string', 'max:200'],
            'instruksi' => ['nullable', 'string'],
            'deadline_date' => ['required', 'date'],
            'deadline_time' => ['required', 'date_format:H:i'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:25600'],
            'remove_file' => ['nullable', 'boolean'],
            'link_referensi' => ['nullable', 'url', 'max:255'],
            'action' => ['required', 'in:draft,publish'],
        ]);

        $teacherAssignment = TeacherAssignment::query()
            ->with(['schoolClass', 'subject'])
            ->where('id', $validated['assignment_id'])
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $deadlineAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['deadline_date'].' '.$validated['deadline_time'],
            'Asia/Jakarta'
        );

        $filePath = $assignment->file_path;
        if ($request->boolean('remove_file') && $filePath) {
            Storage::disk('local')->delete($filePath);
            $filePath = null;
        }
        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }
            $filePath = $request->file('file')->store('assignments', 'local');
        }

        $wasDraft = $assignment->status === ContentStatus::Draft;
        $isPublish = $validated['action'] === 'publish';

        $assignment->update([
            'assignment_id' => $teacherAssignment->id,
            'judul' => $validated['judul'],
            'instruksi' => $validated['instruksi'] ?? null,
            'file_path' => $filePath,
            'link_referensi' => $validated['link_referensi'] ?? null,
            'deadline_at' => $deadlineAt,
            'status' => $isPublish ? ContentStatus::Published : ContentStatus::Draft,
        ]);

        if ($wasDraft && $isPublish) {
            $this->notifyClassStudents(
                $teacherAssignment,
                NotificationType::TugasBaru,
                "Tugas Baru: {$assignment->judul}",
                "{$request->user()->nama_lengkap} membuat tugas baru untuk {$teacherAssignment->subject->nama_mapel}.",
                route('siswa.assignments.show', $assignment)
            );
        }

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $teacherAssignment->id, 'tab' => 'tugas'])
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroyAssignment(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment->load('teacherAssignment');
        if ($assignment->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $assignmentId = $assignment->assignment_id;
        if ($assignment->file_path) {
            Storage::disk('local')->delete($assignment->file_path);
        }
        $assignment->delete();

        return redirect()->route('guru.classes.show', ['teacherAssignment' => $assignmentId, 'tab' => 'tugas'])
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function monitoring(Request $request, Assignment $assignment): View
    {
        $assignment->load('teacherAssignment.schoolClass', 'teacherAssignment.subject');
        if ($assignment->teacherAssignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $search = trim((string) $request->string('search'));
        $statusFilter = (string) $request->string('status');

        $submissionsByStudent = $assignment->submissions()->get()->keyBy('student_id');

        $allClassStudents = StudentClass::query()
            ->with('student')
            ->where('class_id', $assignment->teacherAssignment->class_id)
            ->get()
            ->map(function (StudentClass $sc) use ($submissionsByStudent): array {
                $submission = $submissionsByStudent->get($sc->student_id);
                $isSubmitted = $submission && $submission->status_kumpul === SubmissionStatus::Submitted;

                return [
                    'student' => $sc->student,
                    'submission' => $submission,
                    'is_submitted' => $isSubmitted,
                ];
            })
            ->sortBy(fn (array $row): string => $row['student']?->nama_lengkap ?? '')
            ->values();

        $totalSiswa = $allClassStudents->count();
        $sudahMengumpulkan = $allClassStudents->where('is_submitted', true)->count();
        $belumMengumpulkan = $totalSiswa - $sudahMengumpulkan;

        $rows = $allClassStudents
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(function (array $row) use ($needle): bool {
                    $name = mb_strtolower($row['student']?->nama_lengkap ?? '');
                    $nis = mb_strtolower($row['student']?->nis_nip ?? '');

                    return str_contains($name, $needle) || str_contains($nis, $needle);
                });
            })
            ->when($statusFilter === 'submitted', fn ($collection) => $collection->where('is_submitted', true))
            ->when($statusFilter === 'not_submitted', fn ($collection) => $collection->where('is_submitted', false))
            ->values();

        return view('guru.assignments.monitoring', [
            'assignment' => $assignment,
            'rows' => $rows,
            'totalSiswa' => $totalSiswa,
            'sudahMengumpulkan' => $sudahMengumpulkan,
            'belumMengumpulkan' => $belumMengumpulkan,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    private function getTeacherAssignments(int $teacherId)
    {
        return TeacherAssignment::query()
            ->with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacherId)
            ->orderBy('id')
            ->get();
    }

    private function notifyClassStudents(
        TeacherAssignment $teacherAssignment,
        NotificationType $type,
        string $judul,
        string $pesan,
        string $targetUrl
    ): void {
        $studentIds = StudentClass::query()
            ->where('class_id', $teacherAssignment->class_id)
            ->pluck('student_id');

        foreach ($studentIds as $studentId) {
            Notification::create([
                'user_id' => $studentId,
                'tipe' => $type,
                'judul' => mb_strimwidth($judul, 0, 150, '...'),
                'pesan' => mb_strimwidth($pesan, 0, 255, '...'),
                'target_url' => $targetUrl,
                'is_read' => false,
            ]);
        }
    }
}
