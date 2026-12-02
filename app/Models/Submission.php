<?php

namespace App\Models;

use App\Enums\GradingStatus;
use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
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
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_kumpul' => SubmissionStatus::class,
            'submitted_at' => 'datetime',
            'nilai' => 'integer',
            'status_nilai' => GradingStatus::class,
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class, 'task_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
