<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\ContentStatus;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $student->loadMissing('studentClass.schoolClass');
        $schoolClass = $student->studentClass?->schoolClass;

        if (! $schoolClass) {
            return view('siswa.dashboard', [
                'student' => $student,
                'schoolClass' => null,
                'belumDikerjakan' => 0,
                'terlewat' => 0,
                'sudahDikerjakan' => 0,
                'materials' => collect(),
                'assignments' => collect(),
                'submissionsByTask' => collect(),
            ]);
        }

        $materials = Material::query()
            ->with(['teacherAssignment.subject', 'teacherAssignment.teacher'])
            ->where('status', ContentStatus::Published)
            ->whereHas('teacherAssignment', fn ($q) => $q->where('class_id', $schoolClass->id))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $allAssignments = Assignment::query()
            ->with(['teacherAssignment.subject', 'teacherAssignment.teacher'])
            ->where('status', ContentStatus::Published)
            ->whereHas('teacherAssignment', fn ($q) => $q->where('class_id', $schoolClass->id))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $submissionsByTask = Submission::query()
            ->where('student_id', $student->id)
            ->whereIn('task_id', $allAssignments->pluck('id'))
            ->get()
            ->keyBy('task_id');

        $belumDikerjakan = 0;
        $terlewat = 0;
        $sudahDikerjakan = 0;

        foreach ($allAssignments as $task) {
            $submission = $submissionsByTask->get($task->id);
            $isSubmitted = $submission && $submission->status_kumpul === SubmissionStatus::Submitted;

            if ($isSubmitted) {
                $sudahDikerjakan++;
            } elseif ($task->isPastDeadline()) {
                $terlewat++;
            } else {
                $belumDikerjakan++;
            }
        }

        return view('siswa.dashboard', [
            'student' => $student,
            'schoolClass' => $schoolClass,
            'belumDikerjakan' => $belumDikerjakan,
            'terlewat' => $terlewat,
            'sudahDikerjakan' => $sudahDikerjakan,
            'materials' => $materials,
            'assignments' => $allAssignments->take(5),
            'submissionsByTask' => $submissionsByTask,
        ]);
    }
}
