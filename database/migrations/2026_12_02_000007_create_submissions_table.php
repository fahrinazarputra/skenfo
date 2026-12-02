<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('task_id');
            $table->foreignId('student_id');
            $table->text('jawaban_teks')->nullable();
            $table->string('link_jawaban', 255)->nullable();
            $table->string('file_path', 255)->nullable();
            $table->enum('status_kumpul', ['draft', 'submitted'])->default('draft');
            $table->dateTime('submitted_at')->nullable();
            $table->unsignedTinyInteger('nilai')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->enum('status_nilai', ['pending', 'graded'])->default('pending');

            $table->foreign('task_id', 'fk_submissions_task')
                ->references('id')
                ->on('assignments')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('student_id', 'fk_submissions_student')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['task_id', 'student_id'], 'unique_task_student');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            DB::statement('ALTER TABLE submissions ADD CONSTRAINT check_nilai CHECK (nilai IS NULL OR nilai BETWEEN 0 AND 100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
