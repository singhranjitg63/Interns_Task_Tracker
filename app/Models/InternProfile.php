<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * InternProfile Model
 */
class InternProfile extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * TABLE NAME
     */
    protected $table = 'intern_profiles';

    /**
     * FILLABLE
     * phone, joining_date, status are set via InternService.
     * user_id is set programmatically when creating a profile for a user.
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'phone',
        'joining_date',
        'status',
    ];

    /**
     * CASTS
     * joining_date → Carbon date instance for easy date formatting in Blade.
    */
    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
        ];
    }

    // Check if this intern's account is active.
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if this intern's account is inactive.
     * Used by: Intern list page (badge color, row highlighting)
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    // RELATIONSHIP: user (BelongsTo)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // SCOPE: active
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // SCOPE: inactive
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}
