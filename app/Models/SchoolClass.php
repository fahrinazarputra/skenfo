<?php

namespace App\Models;

use App\Enums\TingkatKelas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'classes';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'tahun_ajaran',
        'status_aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tingkat' => TingkatKelas::class,
            'status_aktif' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function studentClasses(): HasMany
    {
        return $this->hasMany(StudentClass::class, 'class_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_classes', 'class_id', 'student_id')
            ->withPivot('assigned_at');
    }

    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class, 'class_id');
    }
}
