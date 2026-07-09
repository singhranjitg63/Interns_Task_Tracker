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

    // image added for Module 2 photo support
    protected $fillable = [
        'user_id',
        'phone',
        'joining_date',
        'status',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Returns the stored photo URL, or a ui-avatars.com placeholder generated from the linked user's name
    public function imageUrl(): string
    {
        if ($this->image) {
            return Storage::url($this->image);
        }

        $name = urlencode($this->user?->name ?? 'Intern');

        return "https://ui-avatars.com/api/?name={$name}&background=6c757d&color=fff";
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
    // Alias for imageUrl() — matches the method name used in layouts/app.blade.php
public function profilePhotoUrl(): string
{
    return $this->imageUrl();
}
}