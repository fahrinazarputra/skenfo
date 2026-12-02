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
        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('teacher_id');
            $table->foreignId('class_id');
            $table->foreignId('subject_id');

            $table->foreign('teacher_id', 'fk_teacher_assignments_teacher')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('class_id', 'fk_teacher_assignments_class')
                ->references('id')
                ->on('classes')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('subject_id', 'fk_teacher_assignments_subject')
                ->references('id')
                ->on('subjects')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['teacher_id', 'class_id', 'subject_id'], 'unique_teacher_assignment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_assignments');
    }
};
