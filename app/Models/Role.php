<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Role Model
 * @property int    $id
 * @property string $role_name
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Role extends Model
{
    use SoftDeletes;

    /**
     * TABLE NAME — explicit
     */
    protected $table = 'roles';

    /**
     * FILLABLE
     * @var list<string>
     */
    protected $fillable = ['role_name'];

    // =========================================================================
    // ROLE NAME CONSTANTS
    // =========================================================================

    /** @var string Team Lead role identifier */
    public const TEAM_LEAD = 'team_lead';

    /** @var string Intern role identifier */
    public const INTERN = 'intern';

    // =========================================================================
    // ELOQUENT RELATIONSHIPS
    // =========================================================================

    /**
     * RELATIONSHIP: users (HasMany)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Check if this role is Team Lead.
     */
    public function isTeamLead(): bool
    {
        return $this->role_name === self::TEAM_LEAD;
    }

    /**
     * Check if this role is Intern.
     */
    public function isIntern(): bool
    {
        return $this->role_name === self::INTERN;
    }

    // =========================================================================
    // QUERY SCOPES
    // =========================================================================

    /**
     * SCOPE: teamLead
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTeamLead($query)
    {
        return $query->where('role_name', self::TEAM_LEAD);
    }

    /**
     * SCOPE: intern
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIntern($query)
    {
        return $query->where('role_name', self::INTERN);
    }
}