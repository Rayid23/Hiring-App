<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JobAnnouncement extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_requirement_id',
        'title',
        'description',
        'deadline',
        'status',
        'published_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function jobRequirement(): BelongsTo
    {
        return $this->belongsTo(JobRequirement::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function approval(): HasOne
    {
        return $this->hasOne(Approval::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
