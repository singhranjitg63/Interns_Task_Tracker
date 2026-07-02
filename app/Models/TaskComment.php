<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * TaskComment Model
 * @property int    $id
 * @property int    $task_id
 * @property int    $user_id
 * @property string $comment
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class TaskComment extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * TABLE NAME — explicit declaration
     */
    protected $table = 'task_comments';

    /**
     * FILLABLE
     * @var list<string>
     */
    protected $fillable = [
        'task_id',
        'user_id',
        'comment',
    ];

    /**
     * CASTS
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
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
     * RELATIONSHIP: user (BelongsTo)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Check if the given user is the author of this comment.
     * @param User $user The user to check authorship against
     * @return bool True if the given user wrote this comment
     */
    public function isAuthoredBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    /**
     * Get a truncated preview of the comment for list views.
     * @param int $length Maximum characters before truncation (default 100)
     * @return string Truncated comment text
     */
    public function preview(int $length = 100): string
    {
        if (mb_strlen($this->comment) <= $length) {
            return $this->comment;
        }

        return mb_substr($this->comment, 0, $length) . '...';
    }

    // =========================================================================
    // QUERY SCOPES
    // =========================================================================

    /**
     * SCOPE: forTask
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $taskId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForTask($query, int $taskId)
    {
        return $query->where('task_id', $taskId)->orderBy('created_at', 'asc');
    }

    /**
     * SCOPE: byUser
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * SCOPE: recent
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}