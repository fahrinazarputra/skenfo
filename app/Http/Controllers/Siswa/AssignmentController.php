<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\ContentStatus;
use App\Enums\GradingStatus;
use App\Enums\NotificationType;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\TeacherAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function newTasks(Request $request): View
    {
        $student = $request->user();
        $student->loadMissing('studentClass.schoolClass');
        $schoolClass = $student->studentClass?->schoolClass;

        $search = trim((string) $request->string('search'));
        $subjectFilter = $request->integer('subject_id');
        $sort = (string) $request->string('sort', 'deadline_asc');

        if (! $schoolClass) {
            return view('siswa.assignments.new', [
                'schoolClass' => null,
                'assignments' => collect(),
                'subjects' => collect(),
                'search' => $search,
                'subjectFilter' => $subjectFilter,
                'sort' => $sort,
            ]);
        }

        $subjects = TeacherAssignment::query()
            ->with('subject')
            ->where('class_id', $schoolClass->id)
            ->get()
            ->pluck('subject')
            ->unique('id')
            ->sortBy('nama_mapel')
            ->values();

        $query = Assignment::query()
            ->with(['teacherAssignment.subject', 'teacherAssignment.teacher'])
            ->where('status', ContentStatus::Published)
            ->where('deadline_at', '>=', now())
            ->whereHas('teacherAssignment', function ($q) use ($schoolClass, $subjectFilter): void {
                $q->where('class_id', $schoolClass->id)
                    ->when($subjectFilter > 0, fn ($sq) => $sq->where('subject_id', $subjectFilter));
            })
            ->whereDoesntHave('submissions', function ($q) use ($student): void {
                $q->where('student_id', $student->id)
                    ->where('status_kumpul', SubmissionStatus::Submitted);
            })
            ->when($search !== '', fn ($q) => $q->where('judul', 'like', "%{$search}%"));

        match ($sort) {
            'deadline_desc' => $query->orderByDesc('deadline_at'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderBy('deadline_at'),
        };

        return view('siswa.assignments.new', [
            'schoolClass' => $schoolClass,
            'assignments' => $query->get(),
            'subjects' => $subjects,
            'search' => $search,
            'subjectFilter' => $subjectFilter,
            'sort' => $sort,
        ]);
    }

    public function show(Request $request, Assignment $assignment): View
    {
        $student = $request->user();
        $student->loadMissing('studentClass.schoolClass');
        $schoolClass = $student->studentClass?->schoolClass;

        $assignment->load(['teacherAssignment.schoolClass', 'teacherAssignment.subject', 'teacherAssignment.teacher']);

        if (
            ! $schoolClass ||
            $assignment->status !== ContentStatus::Published ||
            $assignment->teacherAssignment->class_id !== $schoolClass->id
        ) {
            abort(403);
        }

        $submission = Submission::query()
            ->where('task_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return view('siswa.assignments.show', [
            'assignment' => $assignment,
            'submission' => $submission,
            'schoolClass' => $schoolClass,
        ]);
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        $student = $request->user();
        $student->loadMissing('studentClass.schoolClass');
        $schoolClass = $student->studentClass?->schoolClass;

        $assignment->load('teacherAssignment.schoolClass');

        if (
            ! $schoolClass ||
            $assignment->status !== ContentStatus::Published ||
            $assignment->teacherAssignment->class_id !== $schoolClass->id
        ) {
            abort(403);
        }

        if ($assignment->isPastDeadline()) {
            return back()->with('error', 'Batas waktu pengumpulan telah berakhir. Tugas berstatus Terlewat.');
        }

        $existing = Submission::query()
            ->where('task_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing && $existing->status_kumpul === SubmissionStatus::Submitted) {
            return back()->with('error', 'Tugas ini sudah dikumpulkan sebelumnya.');
        }

        $validated = $request->validate([
            'jawaban_teks' => ['nullable', 'string'],
            'link_jawaban' => ['nullable', 'url', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,jpg,jpeg,png', 'max:25600'],
            'remove_file' => ['nullable', 'boolean'],
            'action' => ['required', 'in:draft,submit'],
        ], [
            'link_jawaban.url' => 'Format link jawaban tidak valid.',
            'file.mimes' => 'Format file harus PDF, DOCX, ZIP, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 25 MB.',
        ]);

        $filePath = $existing?->file_path;
        if ($request->boolean('remove_file') && $filePath) {
            Storage::disk('local')->delete($filePath);
            $filePath = null;
        }
        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }
            $filePath = $request->file('file')->store('submissions', 'local');
        }

        $isFinalSubmit = $validated['action'] === 'submit';
        $jawabanTeks = trim((string) ($validated['jawaban_teks'] ?? ''));
        $linkJawaban = trim((string) ($validated['link_jawaban'] ?? ''));

        if ($isFinalSubmit && $jawabanTeks === '' && $linkJawaban === '' && ! $filePath) {
            return back()
                ->withInput()
                ->with('error', 'Isi minimal satu metode jawaban (teks, link, atau file lampiran) sebelum mengirim tugas.');
        }

        Submission::updateOrCreate(
            [
                'task_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'jawaban_teks' => $jawabanTeks !== '' ? $jawabanTeks : null,
                'link_jawaban' => $linkJawaban !== '' ? $linkJawaban : null,
                'file_path' => $filePath,
                'status_kumpul' => $isFinalSubmit ? SubmissionStatus::Submitted : SubmissionStatus::Draft,
                'submitted_at' => $isFinalSubmit ? now() : null,
                'status_nilai' => GradingStatus::Pending,
            ]
        );

        if ($isFinalSubmit) {
            Notification::create([
                'user_id' => $assignment->teacherAssignment->teacher_id,
                'tipe' => NotificationType::PengumpulanTugas,
                'judul' => mb_strimwidth("Pengumpulan Tugas: {$assignment->judul}", 0, 150, '...'),
                'pesan' => mb_strimwidth("{$student->nama_lengkap} ({$schoolClass->nama_kelas}) telah mengumpulkan tugas.", 0, 255, '...'),
                'target_url' => route('guru.grading.submissions', [$assignment->teacherAssignment, $assignment]),
                'is_read' => false,
            ]);
        }

        return redirect()->route('siswa.assignments.show', $assignment)
            ->with('success', $isFinalSubmit ? 'Tugas berhasil dikumpulkan.' : 'Draft jawaban berhasil disimpan.');
    }

    public function history(Request $request): View
    {
        $student = $request->user();
        $student->loadMissing('studentClass.schoolClass');
        $schoolClass = $student->studentClass?->schoolClass;

        $tab = (string) $request->string('tab', 'submitted');
        if (! in_array($tab, ['submitted', 'missed'], true)) {
            $tab = 'submitted';
        }

        $search = trim((string) $request->string('search'));
        $subjectFilter = $request->integer('subject_id');
        $sort = (string) $request->string('sort', 'newest');

        if (! $schoolClass) {
            return view('siswa.assignments.history', [
                'schoolClass' => null,
                'tab' => $tab,
                'submittedItems' => collect(),
                'missedItems' => collect(),
                'subjects' => collect(),
                'search' => $search,
                'subjectFilter' => $subjectFilter,
                'sort' => $sort,
            ]);
        }

        $subjects = TeacherAssignment::query()
            ->with('subject')
            ->where('class_id', $schoolClass->id)
            ->get()
            ->pluck('subject')
            ->unique('id')
            ->sortBy('nama_mapel')
            ->values();

        $allPublished = Assignment::query()
            ->with(['teacherAssignment.subject', 'teacherAssignment.teacher'])
            ->where('status', ContentStatus::Published)
            ->whereHas('teacherAssignment', function ($q) use ($schoolClass, $subjectFilter): void {
                $q->where('class_id', $schoolClass->id)
                    ->when($subjectFilter > 0, fn ($sq) => $sq->where('subject_id', $subjectFilter));
            })
            ->when($search !== '', fn ($q) => $q->where('judul', 'like', "%{$search}%"))
            ->get();

        $submissionsByTask = Submission::query()
            ->where('student_id', $student->id)
            ->whereIn('task_id', $allPublished->pluck('id'))
            ->get()
            ->keyBy('task_id');

        $submittedItems = collect();
        $missedItems = collect();

        foreach ($allPublished as $task) {
            $submission = $submissionsByTask->get($task->id);
            if ($submission && $submission->status_kumpul === SubmissionStatus::Submitted) {
                $submittedItems->push([
                    'assignment' => $task,
                    'submission' => $submission,
                ]);
            } elseif ($task->isPastDeadline()) {
                $missedItems->push([
                    'assignment' => $task,
                    'submission' => $submission,
                ]);
            }
        }

        $submittedItems = $sort === 'oldest'
            ? $submittedItems->sortBy(fn (array $item) => $item['submission']->submitted_at?->timestamp ?? 0)->values()
            : $submittedItems->sortByDesc(fn (array $item) => $item['submission']->submitted_at?->timestamp ?? 0)->values();

        $missedItems = $sort === 'oldest'
            ? $missedItems->sortBy(fn (array $item) => $item['assignment']->deadline_at->timestamp)->values()
            : $missedItems->sortByDesc(fn (array $item) => $item['assignment']->deadline_at->timestamp)->values();

        return view('siswa.assignments.history', [
            'schoolClass' => $schoolClass,
            'tab' => $tab,
            'submittedItems' => $submittedItems,
            'missedItems' => $missedItems,
            'subjects' => $subjects,
            'search' => $search,
            'subjectFilter' => $subjectFilter,
            'sort' => $sort,
        ]);
    }
}
