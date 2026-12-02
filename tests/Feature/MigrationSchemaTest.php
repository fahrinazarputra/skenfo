<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_expected_tables_and_columns_are_created(): void
    {
        $expectedSchema = [
            'users' => [
                'id',
                'nama_lengkap',
                'username',
                'nis_nip',
                'password',
                'role',
                'status_aktif',
                'created_at',
            ],
            'classes' => [
                'id',
                'nama_kelas',
                'tingkat',
                'tahun_ajaran',
                'status_aktif',
                'created_at',
            ],
            'subjects' => [
                'id',
                'kode_mapel',
                'nama_mapel',
            ],
            'student_classes' => [
                'id',
                'student_id',
                'class_id',
                'assigned_at',
            ],
            'teacher_assignments' => [
                'id',
                'teacher_id',
                'class_id',
                'subject_id',
            ],
            'materials' => [
                'id',
                'assignment_id',
                'judul',
                'deskripsi',
                'file_path',
                'link_eksternal',
                'status',
                'published_at',
            ],
            'assignments' => [
                'id',
                'assignment_id',
                'judul',
                'instruksi',
                'file_path',
                'link_referensi',
                'deadline_at',
                'status',
                'created_at',
            ],
            'submissions' => [
                'id',
                'task_id',
                'student_id',
                'jawaban_teks',
                'link_jawaban',
                'file_path',
                'status_kumpul',
                'submitted_at',
                'nilai',
                'catatan_guru',
                'status_nilai',
            ],
            'notifications' => [
                'id',
                'user_id',
                'tipe',
                'judul',
                'pesan',
                'target_url',
                'is_read',
                'created_at',
            ],
        ];

        foreach ($expectedSchema as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Table [{$table}] does not exist.");
            $this->assertSame($columns, Schema::getColumnListing($table), "Columns for [{$table}] do not match.");
        }
    }
}
