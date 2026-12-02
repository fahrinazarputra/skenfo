<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    public const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'assignment_id',
        'judul',
        'instruksi',
        'file_path',
        'link_referensi',
        'deadline_at',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline_at' => 'datetime',
            'status' => ContentStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function teacherAssignment(): BelongsTo
    {
        return $this->belongsTo(TeacherAssignment::class, 'assignment_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'task_id');
    }

    public function isPastDeadline(): bool
    {
        return $this->deadline_at->isPast();
    }
}
