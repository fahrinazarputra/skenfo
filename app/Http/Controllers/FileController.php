<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function downloadMaterial(Request $request, Material $material): StreamedResponse
    {
        $user = $request->user();
        $material->loadMissing('teacherAssignment');

        if ($user->role === UserRole::Guru) {
            if ($material->teacherAssignment->teacher_id !== $user->id) {
                abort(403);
            }
        } elseif ($user->role === UserRole::Siswa) {
            $studentClassId = $user->studentClass?->class_id;
            if (
                $material->status !== ContentStatus::Published ||
                ! $studentClassId ||
                $material->teacherAssignment->class_id !== $studentClassId
            ) {
                abort(403);
            }
        } else {
            abort(403);
        }

        return $this->streamPrivateFile($material->file_path);
    }

    public function downloadAssignment(Request $request, Assignment $assignment): StreamedResponse
    {
        $user = $request->user();
        $assignment->loadMissing('teacherAssignment');

        if ($user->role === UserRole::Guru) {
            if ($assignment->teacherAssignment->teacher_id !== $user->id) {
                abort(403);
            }
        } elseif ($user->role === UserRole::Siswa) {
            $studentClassId = $user->studentClass?->class_id;
            if (
                $assignment->status !== ContentStatus::Published ||
                ! $studentClassId ||
                $assignment->teacherAssignment->class_id !== $studentClassId
            ) {
                abort(403);
            }
        } else {
            abort(403);
        }

        return $this->streamPrivateFile($assignment->file_path);
    }

    public function downloadSubmission(Request $request, Submission $submission): StreamedResponse
    {
        $user = $request->user();
        $submission->loadMissing('assignment.teacherAssignment');

        if ($user->role === UserRole::Guru) {
            if ($submission->assignment->teacherAssignment->teacher_id !== $user->id) {
                abort(403);
            }
        } elseif ($user->role === UserRole::Siswa) {
            if ($submission->student_id !== $user->id) {
                abort(403);
            }
        } else {
            abort(403);
        }

        return $this->streamPrivateFile($submission->file_path);
    }

    private function streamPrivateFile(?string $path): StreamedResponse
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->download($path, basename($path));
    }
}
