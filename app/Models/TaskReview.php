<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * TaskReview Model
 * @property int    $id
 * @property int    $task_id
 * @property int    $task_submission_id
 * @property int    $reviewer_id
 * @property string $decision
 * @property string|null $review_comment
 * @property string|null $rejection_reason
 * @property \Illuminate\Support\Carbon $reviewed_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class TaskReview extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * TABLE NAME — explicit for safety
     */
    protected $table = 'task_reviews';

    /**
     * FILLABLE
     * All columns settable via TaskReview::create() in ReviewService.
     * @var list<string>
     */
    protected $fillable = [
        'task_id',
        'task_submission_id',
        'reviewer_id',
        'decision',
        'review_comment',
        'rejection_reason',
        'reviewed_at',
    ];

    /**
     * CASTS
     * reviewed_at → Carbon datetime for formatted display.
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    // =========================================================================
    // DECISION CONSTANTS
    // Why: Avoid magic strings in services, policies, and blade.
    // Use TaskReview::DECISION_APPROVED instead of 'approved'.
    // =========================================================================

    /** @var string Submission accepted — task workflow complete */
    public const DECISION_APPROVED = 'approved';

    /** @var string Submission rejected — intern must resubmit */
    public const DECISION_REJECTED = 'rejected';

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
     * RELATIONSHIP: submission (BelongsTo TaskSubmission)
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(TaskSubmission::class, 'task_submission_id');
    }

    /**
     * RELATIONSHIP: reviewer (BelongsTo User)
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    // =========================================================================
    // HELPER METHODS
    // Why: Clean, readable status checks used across Blade, Services, Policies.
    // Centralised here — one change propagates everywhere.
    // =========================================================================

    /**
     * Check if this review decision was an approval.
     */
    public function isApproved(): bool
    {
        return $this->decision === self::DECISION_APPROVED;
    }

    /**
     * Check if this review decision was a rejection.
     */
    public function isRejected(): bool
    {
        return $this->decision === self::DECISION_REJECTED;
    }

    /**
     * Check if a rejection reason was provided.
     */
    public function hasRejectionReason(): bool
    {
        return $this->isRejected() && ! empty($this->rejection_reason);
    }

    /**
     * Check if a review comment was provided.
     */
    public function hasReviewComment(): bool
    {
        return ! empty($this->review_comment);
    }

    // =========================================================================
    // QUERY SCOPES
    // =========================================================================

    /**
     * SCOPE: approved
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApproved($query)
    {
        return $query->where('decision', self::DECISION_APPROVED);
    }

    /**
     * SCOPE: rejected
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRejected($query)
    {
        return $query->where('decision', self::DECISION_REJECTED);
    }

    /**
     * SCOPE: byReviewer
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $reviewerId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByReviewer($query, int $reviewerId)
    {
        return $query->where('reviewer_id', $reviewerId);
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
}