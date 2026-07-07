<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class InternProfile extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'intern_profiles';

    protected $fillable = [
        'user_id',
        'phone',
        'joining_date',
        'status',
        'profile_photo_path', // added for Module 8
    ];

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
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Public URL for the profile photo, or null if none uploaded yet.
     * Used by the profile view instead of building the path manually.
     */
    public function profilePhotoUrl(): ?string
    {
        return $this->profile_photo_path
            ? Storage::disk('public')->url($this->profile_photo_path)
            : null;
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