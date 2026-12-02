<?php

namespace App\Http\Controllers\Guru;

use App\Enums\ContentStatus;
use App\Enums\GradingStatus;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();

        $teacherAssignments = TeacherAssignment::query()
            ->with(['schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'subject'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('id')
            ->get();

        $pendingTasks = Assignment::query()
            ->with(['teacherAssignment.schoolClass' => fn ($q) => $q->withCount('studentClasses'), 'teacherAssignment.subject'])
            ->where('status', ContentStatus::Published)
            ->whereHas('teacherAssignment', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->withCount([
                'submissions as submitted_count' => fn ($q) => $q->where('status_kumpul', SubmissionStatus::Submitted),
                'submissions as pending_grading_count' => fn ($q) => $q
                    ->where('status_kumpul', SubmissionStatus::Submitted)
                    ->where('status_nilai', GradingStatus::Pending),
            ])
            ->orderByDesc('created_at')
            ->get()
            ->filter(fn (Assignment $task): bool => $task->pending_grading_count > 0)
            ->values();

        return view('guru.dashboard', [
            'teacher' => $teacher,
            'teacherAssignments' => $teacherAssignments,
            'pendingTasks' => $pendingTasks,
            'totalClasses' => $teacherAssignments->count(),
            'pendingTasksCount' => $pendingTasks->count(),
        ]);
    }
}
