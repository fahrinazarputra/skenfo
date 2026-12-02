<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\GradingStatus;
use App\Enums\NotificationType;
use App\Enums\SubmissionStatus;
use App\Enums\TingkatKelas;
use App\Enums\UserRole;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Notification;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SkenfoApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_login_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Selamat Datang di Portal E-Learning SKENFO');
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun SKENFO');
    }

    public function test_users_can_login_with_username_or_nis_nip_and_inactive_users_are_blocked(): void
    {
        $admin = User::factory()->adminTu()->create([
            'username' => 'admin.test',
            'nis_nip' => '1990001',
            'password' => Hash::make('secret123'),
        ]);

        $inactive = User::factory()->siswa()->inactive()->create([
            'username' => 'siswa.nonaktif',
            'nis_nip' => '2024999',
            'password' => Hash::make('secret123'),
        ]);

        // Inactive user blocked
        $this->post('/login', [
            'login' => $inactive->nis_nip,
            'password' => 'secret123',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        // Login with NIS/NIP
        $this->post('/login', [
            'login' => $admin->nis_nip,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_rbac_prevents_cross_role_and_cross_teacher_or_class_access(): void
    {
        $admin = User::factory()->adminTu()->create();
        $guruA = User::factory()->guru()->create();
        $guruB = User::factory()->guru()->create();
        $siswaA = User::factory()->siswa()->create();
        $siswaB = User::factory()->siswa()->create();

        $kelasA = SchoolClass::create(['nama_kelas' => 'XI RPL 1', 'tingkat' => TingkatKelas::XI, 'tahun_ajaran' => '2026/2027', 'status_aktif' => true]);
        $kelasB = SchoolClass::create(['nama_kelas' => 'XI RPL 2', 'tingkat' => TingkatKelas::XI, 'tahun_ajaran' => '2026/2027', 'status_aktif' => true]);
        $mapel = Subject::create(['kode_mapel' => 'WEB', 'nama_mapel' => 'Pemrograman Web']);

        StudentClass::create(['student_id' => $siswaA->id, 'class_id' => $kelasA->id]);
        StudentClass::create(['student_id' => $siswaB->id, 'class_id' => $kelasB->id]);

        $taGuruB = TeacherAssignment::create([
            'teacher_id' => $guruB->id,
            'class_id' => $kelasB->id,
            'subject_id' => $mapel->id,
        ]);

        $taskKelasB = Assignment::create([
            'assignment_id' => $taGuruB->id,
            'judul' => 'Tugas Kelas B',
            'deadline_at' => now()->addDays(2),
            'status' => ContentStatus::Published,
        ]);

        $draftTaskKelasB = Assignment::create([
            'assignment_id' => $taGuruB->id,
            'judul' => 'Draft Tugas Kelas B',
            'deadline_at' => now()->addDays(2),
            'status' => ContentStatus::Draft,
        ]);

        // Cross-role checks
        $this->actingAs($siswaA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($siswaA)->get(route('guru.dashboard'))->assertForbidden();
        $this->actingAs($guruA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('guru.dashboard'))->assertForbidden();

        // Guru A cannot access Guru B's class or monitoring
        $this->actingAs($guruA)->get(route('guru.classes.show', $taGuruB))->assertForbidden();
        $this->actingAs($guruA)->get(route('guru.assignments.monitoring', $taskKelasB))->assertForbidden();

        // Siswa A cannot access Class B's assignment, nor Siswa B access a draft assignment
        $this->actingAs($siswaA)->get(route('siswa.assignments.show', $taskKelasB))->assertForbidden();
        $this->actingAs($siswaB)->get(route('siswa.assignments.show', $draftTaskKelasB))->assertForbidden();
    }

    public function test_admin_tu_can_manage_users_classes_and_plotting(): void
    {
        $admin = User::factory()->adminTu()->create();
        $this->actingAs($admin);

        // Create class
        $this->post(route('admin.classes.store'), [
            'nama_kelas' => 'X RPL 1',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => '1',
        ])->assertRedirect(route('admin.classes.index'));

        $kelas = SchoolClass::where('nama_kelas', 'X RPL 1')->firstOrFail();

        // Create siswa with class placement
        $this->post(route('admin.users.store'), [
            'nama_lengkap' => 'Siswa Baru',
            'username' => 'siswa.baru',
            'nis_nip' => '20260001',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::Siswa->value,
            'class_id' => $kelas->id,
        ])->assertRedirect(route('admin.users.index'));

        $siswa = User::where('username', 'siswa.baru')->firstOrFail();
        $this->assertDatabaseHas('student_classes', [
            'student_id' => $siswa->id,
            'class_id' => $kelas->id,
        ]);

        // Create guru & subject & plot
        $guru = User::factory()->guru()->create();
        $this->post(route('admin.subjects.store'), [
            'kode_mapel' => 'PBO',
            'nama_mapel' => 'Pemrograman Berorientasi Objek',
        ])->assertRedirect(route('admin.plotting-guru.index'));

        $subject = Subject::where('kode_mapel', 'PBO')->firstOrFail();

        $this->post(route('admin.plotting-guru.store'), [
            'class_id' => $kelas->id,
            'teacher_id' => $guru->id,
            'subject_id' => $subject->id,
        ])->assertRedirect(route('admin.plotting-guru.index'));

        $this->assertDatabaseHas('teacher_assignments', [
            'teacher_id' => $guru->id,
            'class_id' => $kelas->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_guru_publishes_content_and_grades_student_submission_while_deadline_lock_is_enforced(): void
    {
        $guru = User::factory()->guru()->create();
        $siswa = User::factory()->siswa()->create();
        $kelas = SchoolClass::create(['nama_kelas' => 'XII RPL 2', 'tingkat' => TingkatKelas::XII, 'tahun_ajaran' => '2026/2027', 'status_aktif' => true]);
        $mapel = Subject::create(['kode_mapel' => 'PW', 'nama_mapel' => 'Pemrograman Web']);

        StudentClass::create(['student_id' => $siswa->id, 'class_id' => $kelas->id]);
        $ta = TeacherAssignment::create(['teacher_id' => $guru->id, 'class_id' => $kelas->id, 'subject_id' => $mapel->id]);

        // Guru publishes material & assignment
        $this->actingAs($guru)->post(route('guru.materials.store'), [
            'assignment_id' => $ta->id,
            'judul' => 'Materi REST API',
            'deskripsi' => 'Pelajari JSON',
            'action' => 'publish',
        ])->assertRedirect();

        $this->assertDatabaseHas('materials', [
            'assignment_id' => $ta->id,
            'judul' => 'Materi REST API',
            'status' => ContentStatus::Published->value,
        ]);

        $this->actingAs($guru)->post(route('guru.assignments.store'), [
            'assignment_id' => $ta->id,
            'judul' => 'Tugas REST API',
            'instruksi' => 'Buat endpoint',
            'deadline_date' => now()->addDays(3)->format('Y-m-d'),
            'deadline_time' => '23:59',
            'action' => 'publish',
        ])->assertRedirect();

        $assignment = Assignment::where('judul', 'Tugas REST API')->firstOrFail();

        // Student receives notifications for material and assignment
        $this->assertEquals(2, Notification::where('user_id', $siswa->id)->count());

        // Student saves draft then submits
        $this->actingAs($siswa)->post(route('siswa.assignments.submit', $assignment), [
            'jawaban_teks' => 'Draft awal',
            'action' => 'draft',
        ])->assertRedirect(route('siswa.assignments.show', $assignment));

        $this->assertDatabaseHas('submissions', [
            'task_id' => $assignment->id,
            'student_id' => $siswa->id,
            'status_kumpul' => SubmissionStatus::Draft->value,
        ]);

        $this->actingAs($siswa)->post(route('siswa.assignments.submit', $assignment), [
            'jawaban_teks' => 'Jawaban final REST API',
            'link_jawaban' => 'https://github.com/example/repo',
            'action' => 'submit',
        ])->assertRedirect(route('siswa.assignments.show', $assignment));

        $submission = Submission::where('task_id', $assignment->id)->where('student_id', $siswa->id)->firstOrFail();
        $this->assertSame(SubmissionStatus::Submitted, $submission->status_kumpul);

        // Teacher receives submission notification & grades submission
        $this->assertDatabaseHas('notifications', [
            'user_id' => $guru->id,
            'tipe' => NotificationType::PengumpulanTugas->value,
        ]);

        $this->actingAs($guru)->post(route('guru.grading.grade', $submission), [
            'nilai' => 95,
            'catatan_guru' => 'Sangat baik!',
        ])->assertRedirect();

        $submission->refresh();
        $this->assertSame(95, $submission->nilai);
        $this->assertSame(GradingStatus::Graded, $submission->status_nilai);

        // Student cannot submit an assignment past its deadline
        $expiredTask = Assignment::create([
            'assignment_id' => $ta->id,
            'judul' => 'Tugas Terlewat',
            'deadline_at' => now()->subDay(),
            'status' => ContentStatus::Published,
        ]);

        $this->actingAs($siswa)->post(route('siswa.assignments.submit', $expiredTask), [
            'jawaban_teks' => 'Terlambat',
            'action' => 'submit',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('submissions', [
            'task_id' => $expiredTask->id,
            'student_id' => $siswa->id,
        ]);
    }

    public function test_all_role_pages_render_without_errors(): void
    {
        $this->seed();

        $admin = User::where('username', 'admin.tu')->firstOrFail();
        $guru = User::where('username', 'budi.santoso')->firstOrFail();
        $siswa = User::where('username', 'raka.pratama')->firstOrFail();

        $studentUser = User::where('username', 'nadia.putri')->firstOrFail();
        $teacherAssignment = TeacherAssignment::where('teacher_id', $guru->id)->firstOrFail();
        $material = Material::where('assignment_id', $teacherAssignment->id)->firstOrFail();
        $assignment = Assignment::where('assignment_id', $teacherAssignment->id)->firstOrFail();

        // Admin TU pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $studentUser))->assertOk();
        $this->actingAs($admin)->get(route('admin.classes.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.plotting-siswa.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.plotting-guru.index'))->assertOk();

        // Guru pages
        $this->actingAs($guru)->get(route('guru.dashboard'))->assertOk();
        $this->actingAs($guru)->get(route('guru.classes.index'))->assertOk();
        $this->actingAs($guru)->get(route('guru.classes.show', $teacherAssignment))->assertOk();
        $this->actingAs($guru)->get(route('guru.classes.show', ['teacherAssignment' => $teacherAssignment, 'tab' => 'materi']))->assertOk();
        $this->actingAs($guru)->get(route('guru.classes.show', ['teacherAssignment' => $teacherAssignment, 'tab' => 'tugas']))->assertOk();
        $this->actingAs($guru)->get(route('guru.content.index'))->assertOk();
        $this->actingAs($guru)->get(route('guru.content.index', ['tab' => 'tugas']))->assertOk();
        $this->actingAs($guru)->get(route('guru.materials.create'))->assertOk();
        $this->actingAs($guru)->get(route('guru.materials.edit', $material))->assertOk();
        $this->actingAs($guru)->get(route('guru.assignments.create'))->assertOk();
        $this->actingAs($guru)->get(route('guru.assignments.edit', $assignment))->assertOk();
        $this->actingAs($guru)->get(route('guru.assignments.monitoring', $assignment))->assertOk();
        $this->actingAs($guru)->get(route('guru.grading.index'))->assertOk();
        $this->actingAs($guru)->get(route('guru.grading.tasks', $teacherAssignment))->assertOk();
        $this->actingAs($guru)->get(route('guru.grading.submissions', [$teacherAssignment, $assignment]))->assertOk();

        // Siswa pages
        $this->actingAs($siswa)->get(route('siswa.dashboard'))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.assignments.new'))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.assignments.show', $assignment))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.assignments.history'))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.assignments.history', ['tab' => 'missed']))->assertOk();
    }
}
