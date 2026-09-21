<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'problem_id',
        'repair_guide_id',
        'troubleshooting_result_id',
        'status',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function problem(): BelongsTo
    {
        return $this->belongsTo(Problem::class);
    }

    public function repairGuide(): BelongsTo
    {
        return $this->belongsTo(RepairGuide::class);
    }

    public function troubleshootingResult(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingResult::class);
    }
}
