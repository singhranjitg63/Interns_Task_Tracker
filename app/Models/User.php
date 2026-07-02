<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    /**
     * FILLABLE
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * HIDDEN
     * Fields excluded from toArray() and toJson() output.
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * CASTS
     * Automatic type casting on attribute get/set.
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Check if this user is a Team Lead.
     * Used by: EnsureRole middleware, Policies, Blade @if($user->isTeamLead())
     */
    public function isTeamLead(): bool
    {
        return $this->role === 'team_lead';
    }

    /**
     * Check if this user is an Intern.
     * Used by: EnsureRole middleware, Policies, Blade @if($user->isIntern())
     */
    public function isIntern(): bool
    {
        return $this->role === 'intern';
    }

    // RELATIONSHIP: internProfile (HasOne)
    public function internProfile(): HasOne
    {
        return $this->hasOne(InternProfile::class);
    }

    // RELATIONSHIP: createdTasks (HasMany) 
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    // RELATIONSHIP: assignedTasks (HasMany)
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_intern_id');
    }

    // RELATIONSHIP: taskSubmissions (HasMany)
    public function taskSubmissions(): HasMany
    {
        return $this->hasMany(TaskSubmission::class, 'intern_id');
    }

    // RELATIONSHIP: taskReviews (HasMany)
    public function taskReviews(): HasMany
    {
        return $this->hasMany(TaskReview::class, 'reviewer_id');
    }

    // RELATIONSHIP: taskComments (HasMany)
    public function taskComments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }
}