<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * @property int    $id
 * @property string $name
 * @property string $email
 * @property int    $role_id
 * @property string $password
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Role $role
 */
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
        'role_id',
    ];

    /**
     * HIDDEN
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * CASTS
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // =========================================================================
    // ROLE HELPER METHODS
    // =========================================================================

    /**
     * Check if this user is a Team Lead.
     */
    public function isTeamLead(): bool
    {
        return $this->role->role_name === Role::TEAM_LEAD;
    }

    /**
     * Check if this user is an Intern.
     */
    public function isIntern(): bool
    {
        return $this->role->role_name === Role::INTERN;
    }

    // =========================================================================
    // ELOQUENT RELATIONSHIPS
    // =========================================================================

    /**
     * RELATIONSHIP: role (BelongsTo)
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * RELATIONSHIP: internProfile (HasOne)
     */
    public function internProfile(): HasOne
    {
        return $this->hasOne(InternProfile::class);
    }

    /**
     * RELATIONSHIP: createdTasks (HasMany)
     */
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    /**
     * RELATIONSHIP: assignedTasks (HasMany)
     */
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_intern_id');
    }

    /**
     * RELATIONSHIP: taskSubmissions (HasMany)
     */
    public function taskSubmissions(): HasMany
    {
        return $this->hasMany(TaskSubmission::class, 'intern_id');
    }

    /**
     * RELATIONSHIP: taskReviews (HasMany)
     */
    public function taskReviews(): HasMany
    {
        return $this->hasMany(TaskReview::class, 'reviewer_id');
    }

    /**
     * RELATIONSHIP: taskComments (HasMany)
     */
    public function taskComments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }
}