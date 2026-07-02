<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Task Model
*/
class Task extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * TABLE NAME — explicit for clarity
     */
    protected $table = 'tasks';

    /**
     * FILLABLE
     */
    protected $fillable = [
        'title',
        'description',
        'created_by',
        'assigned_intern_id',
        'priority',
        'deadline',
        'status',
        'attachment_path',
    ];

    /**
     * CASTS
    */
    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    /** @var string Task created, intern has not started */
    public const STATUS_PENDING = 'pending';

    /** @var string Intern has started working */
    public const STATUS_IN_PROGRESS = 'in_progress';

    /** @var string Intern submitted their work */
    public const STATUS_SUBMITTED = 'submitted';

    /** @var string Team Lead approved the submission (terminal) */
    public const STATUS_APPROVED = 'approved';

    /** @var string Team Lead rejected; intern must resubmit */
    public const STATUS_REJECTED = 'rejected';


    public const PRIORITY_LOW    = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH   = 'high';


    /**
     * Check if the task is in Pending status.
     * Used by: Blade (show "Start Task" button only if pending)
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the task is In Progress.
     * Used by: Blade (show "Submit Work" button only if in_progress)
     */
    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    /**
     * Check if the task is Submitted (awaiting review).
     * Used by: Team Lead dashboard (tasks awaiting review)
     */
    public function isSubmitted(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    /**
     * Check if the task is Approved (terminal state).
     * Used by: TaskPolicy (block intern from submitting again after approval)
     *          Blade (hide submission form on approved tasks)
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if the task is Rejected.
     * Used by: Blade (show "Resubmit" button, show rejection reason)
     *          Intern dashboard (rejected task count)
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if the task is overdue.
     * An overdue task has a deadline in the past and is NOT approved.
     */
    public function isOverdue(): bool
    {
        return $this->deadline->isPast() && ! $this->isApproved();
    }

    /**
     * Check if the task can still be edited.
     * Per spec §3.3: "Edit a task before it is approved."
     */
    public function isEditable(): bool
    {
        return ! $this->isApproved();
    }

    /**
     * Check if an intern can submit (or resubmit) work on this task.
     * Allowed when status is pending, in_progress, or rejected.
     */
    public function isSubmittable(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_IN_PROGRESS,
            self::STATUS_REJECTED,
        ], true);
    }

    // =========================================================================
    // ELOQUENT RELATIONSHIPS
    // =========================================================================

    /**
     * RELATIONSHIP: creator (BelongsTo User)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * RELATIONSHIP: assignedIntern (BelongsTo User)
     */
    public function assignedIntern(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_intern_id');
    }

    /**
     * RELATIONSHIP: submissions (HasMany)
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(TaskSubmission::class);
    }

    /**
     * RELATIONSHIP: latestSubmission (HasOne)
     */
    public function latestSubmission(): HasOne
    {
        return $this->hasOne(TaskSubmission::class)->latestOfMany();
    }

    /**
     * RELATIONSHIP: reviews (HasMany)
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(TaskReview::class);
    }

    /**
     * RELATIONSHIP: latestReview (HasOne)
     */
    public function latestReview(): HasOne
    {
        return $this->hasOne(TaskReview::class)->latestOfMany();
    }

    /**
     * RELATIONSHIP: comments (HasMany)
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->orderBy('created_at', 'asc');
    }

    // =========================================================================
    // QUERY SCOPES
    // Why: Reusable, chainable query constraints attached to this model.
    // TaskRepository calls these scopes to build filtered queries.
    // Example: Task::pending()->overdue()->forIntern($id)->paginate(15)
    // =========================================================================

    /**
     * SCOPE: overdue
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOverdue($query)
    {
        return $query->whereDate('deadline', '<', now())
                     ->where('status', '!=', self::STATUS_APPROVED);
    }

    /**
     * SCOPE: byStatus
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * SCOPE: byPriority
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $priority
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * SCOPE: forIntern
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $internId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForIntern($query, int $internId)
    {
        return $query->where('assigned_intern_id', $internId);
    }

    /**
     * SCOPE: upcomingDeadline
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcomingDeadline($query, int $days = 7)
    {
        return $query->whereBetween('deadline', [now(), now()->addDays($days)])
                     ->where('status', '!=', self::STATUS_APPROVED);
    }

    /**
     * SCOPE: pending
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * SCOPE: submitted
     */
    public function scopeSubmitted($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    /**
     * SCOPE: approved
     * Shorthand for byStatus('approved').
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * SCOPE: rejected
     * Shorthand for byStatus('rejected').
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }
}
