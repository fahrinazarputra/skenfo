<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('assignment_id');
            $table->string('judul', 200);
            $table->text('instruksi')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('link_referensi', 255)->nullable();
            $table->dateTime('deadline_at');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('assignment_id', 'fk_assignments_teacher_assignment')
                ->references('id')
                ->on('teacher_assignments')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
