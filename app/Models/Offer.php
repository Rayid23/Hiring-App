<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'salary_offered',
        'start_date',
        'expiry_date',
        'terms',
        'status',
        'offered_by',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'salary_offered' => 'decimal:2',
            'start_date' => 'date',
            'expiry_date' => 'date',
            'responded_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function offeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offered_by');
    }
}
