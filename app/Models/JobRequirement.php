<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'department',
        'description',
        'positions_count',
        'skills_required',
        'salary_min',
        'salary_max',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'skills_required' => 'array',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(JobAnnouncement::class);
    }
}
