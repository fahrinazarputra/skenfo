<?php

namespace Database\Seeders;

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
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::create([
            'nama_lengkap' => 'Admin Tata Usaha',
            'username' => 'admin.tu',
            'nis_nip' => '198001012005011001',
            'password' => $password,
            'role' => UserRole::AdminTu,
            'status_aktif' => true,
        ]);

        $budi = User::create([
            'nama_lengkap' => 'Budi Santoso, S.Kom',
            'username' => 'budi.santoso',
            'nis_nip' => '198604122010011008',
            'password' => $password,
            'role' => UserRole::Guru,
            'status_aktif' => true,
        ]);

        $siti = User::create([
            'nama_lengkap' => 'Siti Aminah, S.T',
            'username' => 'siti.aminah',
            'nis_nip' => '199008212015032004',
            'password' => $password,
            'role' => UserRole::Guru,
            'status_aktif' => true,
        ]);

        $hendra = User::create([
            'nama_lengkap' => 'Hendra Wijaya, M.Kom',
            'username' => 'hendra.wijaya',
            'nis_nip' => '197503152005011002',
            'password' => $password,
            'role' => UserRole::Guru,
            'status_aktif' => true,
        ]);

        $raka = User::create([
            'nama_lengkap' => 'Raka Pratama',
            'username' => 'raka.pratama',
            'nis_nip' => '202410045',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        $nadia = User::create([
            'nama_lengkap' => 'Nadia Putri Lestari',
            'username' => 'nadia.putri',
            'nis_nip' => '202410089',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        $ahmad = User::create([
            'nama_lengkap' => 'Ahmad Fauzi',
            'username' => 'ahmad.fauzi',
            'nis_nip' => '202410112',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        $aulia = User::create([
            'nama_lengkap' => 'Aulia Azzahra',
            'username' => 'aulia.azzahra',
            'nis_nip' => '202410092',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        $dimas = User::create([
            'nama_lengkap' => 'Dimas Saputra',
            'username' => 'dimas.saputra',
            'nis_nip' => '202310018',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => false,
        ]);

        // Unplotted students for Plotting Siswa workflow
        User::create([
            'nama_lengkap' => 'Bagas Prasetyo',
            'username' => 'bagas.prasetyo',
            'nis_nip' => '202410145',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        User::create([
            'nama_lengkap' => 'Citra Ayu Ningrum',
            'username' => 'citra.ayu',
            'nis_nip' => '202410148',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        User::create([
            'nama_lengkap' => 'Deni Kurniawan',
            'username' => 'deni.kurniawan',
            'nis_nip' => '202410152',
            'password' => $password,
            'role' => UserRole::Siswa,
            'status_aktif' => true,
        ]);

        // Classes
        $xRpl1 = SchoolClass::create([
            'nama_kelas' => 'X RPL 1',
            'tingkat' => TingkatKelas::X,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        $xDkv1 = SchoolClass::create([
            'nama_kelas' => 'X DKV 1',
            'tingkat' => TingkatKelas::X,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        $xiRpl1 = SchoolClass::create([
            'nama_kelas' => 'XI RPL 1',
            'tingkat' => TingkatKelas::XI,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        $xiRpl2 = SchoolClass::create([
            'nama_kelas' => 'XI RPL 2',
            'tingkat' => TingkatKelas::XI,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        $xiiRpl2 = SchoolClass::create([
            'nama_kelas' => 'XII RPL 2',
            'tingkat' => TingkatKelas::XII,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        $xiiTkj1 = SchoolClass::create([
            'nama_kelas' => 'XII TKJ 1',
            'tingkat' => TingkatKelas::XII,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        SchoolClass::create([
            'nama_kelas' => 'XII AKL 2',
            'tingkat' => TingkatKelas::XII,
            'tahun_ajaran' => '2026/2027',
            'status_aktif' => false,
        ]);

        // Student Class Placements
        StudentClass::create(['student_id' => $raka->id, 'class_id' => $xiiRpl2->id]);
        StudentClass::create(['student_id' => $aulia->id, 'class_id' => $xiiRpl2->id]);
        StudentClass::create(['student_id' => $nadia->id, 'class_id' => $xiRpl2->id]);
        StudentClass::create(['student_id' => $ahmad->id, 'class_id' => $xiiTkj1->id]);
        StudentClass::create(['student_id' => $dimas->id, 'class_id' => $xDkv1->id]);

        // Subjects
        $pemWeb = Subject::create(['kode_mapel' => 'RPL-PW', 'nama_mapel' => 'Pemrograman Web']);
        $pemBergerak = Subject::create(['kode_mapel' => 'RPL-PB', 'nama_mapel' => 'Pemrograman Bergerak']);
        $basisData = Subject::create(['kode_mapel' => 'RPL-BD', 'nama_mapel' => 'Basis Data']);
        $dasarPem = Subject::create(['kode_mapel' => 'RPL-DP', 'nama_mapel' => 'Dasar Pemrograman']);
        $jaringanDasar = Subject::create(['kode_mapel' => 'TKJ-JD', 'nama_mapel' => 'Jaringan Dasar']);
        $bahasaIndo = Subject::create(['kode_mapel' => 'UM-IND', 'nama_mapel' => 'Bahasa Indonesia']);

        // Teacher Assignments
        $taBudiXiiRpl2 = TeacherAssignment::create([
            'teacher_id' => $budi->id,
            'class_id' => $xiiRpl2->id,
            'subject_id' => $pemWeb->id,
        ]);

        $taBudiXiRpl2 = TeacherAssignment::create([
            'teacher_id' => $budi->id,
            'class_id' => $xiRpl2->id,
            'subject_id' => $pemWeb->id,
        ]);

        $taBudiXiRpl1 = TeacherAssignment::create([
            'teacher_id' => $budi->id,
            'class_id' => $xiRpl1->id,
            'subject_id' => $pemWeb->id,
        ]);

        $taBudiXRpl1 = TeacherAssignment::create([
            'teacher_id' => $budi->id,
            'class_id' => $xRpl1->id,
            'subject_id' => $dasarPem->id,
        ]);

        $taSitiXiiRpl2 = TeacherAssignment::create([
            'teacher_id' => $siti->id,
            'class_id' => $xiiRpl2->id,
            'subject_id' => $pemBergerak->id,
        ]);

        TeacherAssignment::create([
            'teacher_id' => $siti->id,
            'class_id' => $xiiTkj1->id,
            'subject_id' => $jaringanDasar->id,
        ]);

        $taHendraXiiRpl2 = TeacherAssignment::create([
            'teacher_id' => $hendra->id,
            'class_id' => $xiiRpl2->id,
            'subject_id' => $basisData->id,
        ]);

        TeacherAssignment::create([
            'teacher_id' => $hendra->id,
            'class_id' => $xRpl1->id,
            'subject_id' => $bahasaIndo->id,
        ]);

        // Materials
        Material::create([
            'assignment_id' => $taBudiXiiRpl2->id,
            'judul' => 'Konsep REST API & Integrasi JSON dengan Fetch',
            'deskripsi' => 'Pelajari struktur request dan response pada REST API menggunakan format JSON serta implementasinya dengan Fetch API.',
            'link_eksternal' => 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDays(1),
        ]);

        Material::create([
            'assignment_id' => $taSitiXiiRpl2->id,
            'judul' => 'State Management Flutter',
            'deskripsi' => 'Memahami konsep StatefulWidget, Provider, dan pengelolaan state aplikasi mobile.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDays(3),
        ]);

        Material::create([
            'assignment_id' => $taHendraXiiRpl2->id,
            'judul' => 'Optimasi Query & Indexing SQL',
            'deskripsi' => 'Teknik indexing pada tabel relasional MySQL untuk mempercepat query SELECT dan JOIN.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDays(6),
        ]);

        Material::create([
            'assignment_id' => $taBudiXiRpl2->id,
            'judul' => 'Routing & Blade Component Laravel',
            'deskripsi' => 'Materi pengenalan arsitektur MVC dan Blade component di Laravel.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDays(2),
        ]);

        // Assignments
        $tugasRestApi = Assignment::create([
            'assignment_id' => $taBudiXiiRpl2->id,
            'judul' => 'Integrasi Endpoint REST API',
            'instruksi' => 'Buatlah halaman daftar data menggunakan Fetch API berdasarkan panduan materi. Kumpulkan tautan repositori GitHub atau arsip ZIP proyek.',
            'link_referensi' => 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch',
            'deadline_at' => now()->addDays(6)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        $tugasFlutter = Assignment::create([
            'assignment_id' => $taSitiXiiRpl2->id,
            'judul' => 'Navigasi Halaman Flutter',
            'instruksi' => 'Implementasikan multi-screen navigation menggunakan Navigator 2.0 / named routes.',
            'deadline_at' => now()->addDays(2)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        $tugasNormalisasi = Assignment::create([
            'assignment_id' => $taHendraXiiRpl2->id,
            'judul' => 'Normalisasi Basis Data 3NF',
            'instruksi' => 'Lakukan normalisasi skema transaksi penjualan dari 1NF hingga 3NF.',
            'deadline_at' => now()->addDays(4)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        $tugasCrudLaravel = Assignment::create([
            'assignment_id' => $taBudiXiiRpl2->id,
            'judul' => 'CRUD Produk Laravel',
            'instruksi' => 'Bangun modul CRUD produk lengkap dengan validasi request.',
            'deadline_at' => now()->subDays(5)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        $tugasTerlewat = Assignment::create([
            'assignment_id' => $taSitiXiiRpl2->id,
            'judul' => 'Layouting Widget Dasar Flutter',
            'instruksi' => 'Buat tampilan profil siswa menggunakan Column, Row, dan Container.',
            'deadline_at' => now()->subDays(8)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        $tugasXiRpl2 = Assignment::create([
            'assignment_id' => $taBudiXiRpl2->id,
            'judul' => 'Latihan Integrasi Endpoint REST API',
            'instruksi' => 'Buatlah halaman daftar data menggunakan Fetch API.',
            'deadline_at' => now()->addDays(5)->setTime(23, 59),
            'status' => ContentStatus::Published,
        ]);

        // Submissions
        Submission::create([
            'task_id' => $tugasNormalisasi->id,
            'student_id' => $raka->id,
            'jawaban_teks' => 'Diagram ERD dan skema tabel 3NF telah disusun lengkap.',
            'link_jawaban' => 'https://github.com/rakapratama/normalisasi-3nf',
            'status_kumpul' => SubmissionStatus::Submitted,
            'submitted_at' => now()->subDay(),
            'status_nilai' => GradingStatus::Pending,
        ]);

        Submission::create([
            'task_id' => $tugasCrudLaravel->id,
            'student_id' => $raka->id,
            'jawaban_teks' => 'Aplikasi CRUD Produk Laravel beserta unit test.',
            'link_jawaban' => 'https://github.com/rakapratama/crud-laravel',
            'status_kumpul' => SubmissionStatus::Submitted,
            'submitted_at' => now()->subDays(6),
            'nilai' => 92,
            'catatan_guru' => 'Struktur controller dan validasi sudah sangat rapi.',
            'status_nilai' => GradingStatus::Graded,
        ]);

        Submission::create([
            'task_id' => $tugasRestApi->id,
            'student_id' => $aulia->id,
            'jawaban_teks' => 'Implementasi Fetch GET & POST selesai.',
            'status_kumpul' => SubmissionStatus::Submitted,
            'submitted_at' => now()->subHours(5),
            'status_nilai' => GradingStatus::Pending,
        ]);

        Submission::create([
            'task_id' => $tugasXiRpl2->id,
            'student_id' => $nadia->id,
            'jawaban_teks' => 'Sudah selesai dan diuji di browser.',
            'status_kumpul' => SubmissionStatus::Submitted,
            'submitted_at' => now()->subHours(3),
            'nilai' => 90,
            'catatan_guru' => 'Bagus, pertahankan konsistensi kode.',
            'status_nilai' => GradingStatus::Graded,
        ]);

        // Notifications
        Notification::create([
            'user_id' => $raka->id,
            'tipe' => NotificationType::MateriBaru,
            'judul' => 'Materi Baru: Konsep REST API & Integrasi JSON dengan Fetch',
            'pesan' => 'Budi Santoso, S.Kom membagikan materi baru untuk mata pelajaran Pemrograman Web.',
            'target_url' => '/siswa/dashboard',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $raka->id,
            'tipe' => NotificationType::TugasBaru,
            'judul' => 'Tugas Baru: Integrasi Endpoint REST API',
            'pesan' => 'Tugas baru pada Pemrograman Web. Segera kerjakan sebelum tenggat waktu.',
            'target_url' => '/siswa/tugas/'.$tugasRestApi->id,
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $budi->id,
            'tipe' => NotificationType::PengumpulanTugas,
            'judul' => 'Pengumpulan Tugas: Integrasi Endpoint REST API',
            'pesan' => 'Aulia Azzahra (XII RPL 2) telah mengumpulkan tugas.',
            'target_url' => '/guru/penilaian/'.$taBudiXiiRpl2->id.'/tugas/'.$tugasRestApi->id,
            'is_read' => false,
        ]);
    }
}
