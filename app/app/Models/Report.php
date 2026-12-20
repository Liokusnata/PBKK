<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'external_id', 'user_id', 'related_report_id', 'title', 'description',
        'address', 'zipcode', 'latitude', 'longitude', 'issue_type', 'status',
        'priority', 'origin', 'case_age_days', 'date_requested', 'date_closed',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'date_requested' => 'datetime',
            'date_closed' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function relatedReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'related_report_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)->latest();
    }
}
