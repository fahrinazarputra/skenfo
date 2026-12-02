<?php

namespace App\Providers;

use App\Enums\ContentStatus;
use App\Enums\GradingStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();

            if (! $user) {
                return;
            }

            $unreadCount = 0;
            $notifications = collect();
            $guruPendingCount = 0;
            $siswaNewTaskCount = 0;
            $siswaClass = null;

            if ($user->role === UserRole::Guru || $user->role === UserRole::Siswa) {
                $unreadCount = $user->notifications()->where('is_read', false)->count();
                $notifications = $user->notifications()->latest('created_at')->limit(8)->get();
            }

            if ($user->role === UserRole::Guru) {
                $guruPendingCount = Submission::query()
                    ->where('status_kumpul', SubmissionStatus::Submitted)
                    ->where('status_nilai', GradingStatus::Pending)
                    ->whereHas('assignment.teacherAssignment', function ($query) use ($user): void {
                        $query->where('teacher_id', $user->id);
                    })
                    ->count();
            }

            if ($user->role === UserRole::Siswa) {
                $user->loadMissing('studentClass.schoolClass');
                $siswaClass = $user->studentClass?->schoolClass;

                if ($siswaClass) {
                    $siswaNewTaskCount = Assignment::query()
                        ->where('status', ContentStatus::Published)
                        ->where('deadline_at', '>=', now())
                        ->whereHas('teacherAssignment', function ($query) use ($siswaClass): void {
                            $query->where('class_id', $siswaClass->id);
                        })
                        ->whereDoesntHave('submissions', function ($query) use ($user): void {
                            $query->where('student_id', $user->id)
                                ->where('status_kumpul', SubmissionStatus::Submitted);
                        })
                        ->count();
                }
            }

            $view->with([
                'navUser' => $user,
                'navUnreadCount' => $unreadCount,
                'navNotifications' => $notifications,
                'navGuruPendingCount' => $guruPendingCount,
                'navSiswaNewTaskCount' => $siswaNewTaskCount,
                'navSiswaClass' => $siswaClass,
            ]);
        });
    }
}
