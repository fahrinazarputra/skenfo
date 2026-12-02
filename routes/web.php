<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentPlottingController;
use App\Http\Controllers\Admin\TeacherPlottingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\Guru\ClassroomController as GuruClassroomController;
use App\Http\Controllers\Guru\ContentController as GuruContentController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\GradingController as GuruGradingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Siswa\AssignmentController as SiswaAssignmentController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use Illuminate\Support\Facades\Route;

// Public Landing & Authentication
Route::view('/', 'landing')->name('landing');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Shared Notifications & Secure File Downloads
Route::middleware('auth')->group(function (): void {
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/files/materials/{material}', [FileController::class, 'downloadMaterial'])->name('files.materials');
    Route::get('/files/assignments/{assignment}', [FileController::class, 'downloadAssignment'])->name('files.assignments');
    Route::get('/files/submissions/{submission}', [FileController::class, 'downloadSubmission'])->name('files.submissions');
});

// Admin TU Module
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin_tu'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/tambah', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/kelas', [SchoolClassController::class, 'index'])->name('classes.index');
        Route::post('/kelas', [SchoolClassController::class, 'store'])->name('classes.store');
        Route::put('/kelas/{schoolClass}', [SchoolClassController::class, 'update'])->name('classes.update');
        Route::delete('/kelas/{schoolClass}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

        Route::get('/plotting-siswa', [StudentPlottingController::class, 'index'])->name('plotting-siswa.index');
        Route::post('/plotting-siswa', [StudentPlottingController::class, 'assign'])->name('plotting-siswa.assign');
        Route::delete('/plotting-siswa/{studentClass}', [StudentPlottingController::class, 'remove'])->name('plotting-siswa.remove');

        Route::get('/plotting-guru', [TeacherPlottingController::class, 'index'])->name('plotting-guru.index');
        Route::post('/plotting-guru', [TeacherPlottingController::class, 'store'])->name('plotting-guru.store');
        Route::put('/plotting-guru/{teacherAssignment}', [TeacherPlottingController::class, 'update'])->name('plotting-guru.update');
        Route::delete('/plotting-guru/{teacherAssignment}', [TeacherPlottingController::class, 'destroy'])->name('plotting-guru.destroy');
        Route::post('/mapel', [TeacherPlottingController::class, 'storeSubject'])->name('subjects.store');
    });

// Guru Module
Route::prefix('guru')
    ->name('guru.')
    ->middleware(['auth', 'role:guru'])
    ->group(function (): void {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kelas', [GuruClassroomController::class, 'index'])->name('classes.index');
        Route::get('/kelas/{teacherAssignment}', [GuruClassroomController::class, 'show'])->name('classes.show');

        Route::get('/materi-tugas', [GuruContentController::class, 'index'])->name('content.index');

        Route::get('/materi/tambah', [GuruContentController::class, 'createMaterial'])->name('materials.create');
        Route::post('/materi', [GuruContentController::class, 'storeMaterial'])->name('materials.store');
        Route::get('/materi/{material}/edit', [GuruContentController::class, 'editMaterial'])->name('materials.edit');
        Route::put('/materi/{material}', [GuruContentController::class, 'updateMaterial'])->name('materials.update');
        Route::delete('/materi/{material}', [GuruContentController::class, 'destroyMaterial'])->name('materials.destroy');

        Route::get('/tugas/tambah', [GuruContentController::class, 'createAssignment'])->name('assignments.create');
        Route::post('/tugas', [GuruContentController::class, 'storeAssignment'])->name('assignments.store');
        Route::get('/tugas/{assignment}/edit', [GuruContentController::class, 'editAssignment'])->name('assignments.edit');
        Route::put('/tugas/{assignment}', [GuruContentController::class, 'updateAssignment'])->name('assignments.update');
        Route::delete('/tugas/{assignment}', [GuruContentController::class, 'destroyAssignment'])->name('assignments.destroy');
        Route::get('/tugas/{assignment}/monitoring', [GuruContentController::class, 'monitoring'])->name('assignments.monitoring');

        Route::get('/penilaian', [GuruGradingController::class, 'index'])->name('grading.index');
        Route::get('/penilaian/{teacherAssignment}', [GuruGradingController::class, 'tasks'])->name('grading.tasks');
        Route::get('/penilaian/{teacherAssignment}/tugas/{assignment}', [GuruGradingController::class, 'submissions'])->name('grading.submissions');
        Route::post('/penilaian/submission/{submission}', [GuruGradingController::class, 'grade'])->name('grading.grade');
    });

// Siswa Module
Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth', 'role:siswa'])
    ->group(function (): void {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/tugas-baru', [SiswaAssignmentController::class, 'newTasks'])->name('assignments.new');
        Route::get('/tugas/{assignment}', [SiswaAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('/tugas/{assignment}/submit', [SiswaAssignmentController::class, 'submit'])->name('assignments.submit');
        Route::get('/riwayat-tugas', [SiswaAssignmentController::class, 'history'])->name('assignments.history');
    });
