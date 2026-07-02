<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * TaskSubmission Model
 * @property int    $id
 * @property int    $task_id
 * @property int    $intern_id
 * @property string $note
 * @property string $file_path
 * @property \Illuminate\Support\Carbon $submitted_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class TaskSubmission extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * TABLE NAME
     * Explicit to prevent misresolution if class is renamed.
     */
    protected $table = 'task_submissions';

    /**
     * FILLABLE
     * All columns that can be mass-assigned via TaskSubmission::create().
     * @var list<string>
     */
    protected $fillable = [
        'task_id',
        'intern_id',
        'note',
        'file_path',
        'submitted_at',
    ];

    /**
     * CASTS
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    // =========================================================================
    // ELOQUENT RELATIONSHIPS
    // =========================================================================

    /**
     * RELATIONSHIP: task (BelongsTo)
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * RELATIONSHIP: intern (BelongsTo User)
     */
    public function intern(): BelongsTo
    {
        return $this->belongsTo(User::class, 'intern_id');
    }

    /**
     * RELATIONSHIP: review (HasOne)
     */
    public function review(): HasOne
    {
        return $this->hasOne(TaskReview::class);
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Check if this submission has been reviewed (approved or rejected).
     */
    public function isReviewed(): bool
    {
        return $this->review !== null;
    }

    /**
     * Check if this submission was approved.
     */
    public function isApproved(): bool
    {
        return $this->review?->decision === 'approved';
    }

    /**
     * Check if this submission was rejected.
     */
    public function isRejected(): bool
    {
        return $this->review?->decision === 'rejected';
    }

    /**
     * Get the original filename from the stored file path.
     */
    public function getFileNameAttribute(): string
    {
        return basename($this->file_path);
    }

    // =========================================================================
    // QUERY SCOPES
    // =========================================================================

    /**
     * SCOPE: pending (not yet reviewed)
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePendingReview($query)
    {
        return $query->whereDoesntHave('review');
    }

    /**
     * SCOPE: forTask
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $taskId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForTask($query, int $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    /**
     * SCOPE: byIntern
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $internId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByIntern($query, int $internId)
    {
        return $query->where('intern_id', $internId);
    }
}