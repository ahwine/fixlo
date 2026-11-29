<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TroubleshootingResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'troubleshooting_flow_id',
        'name',
        'slug',
        'summary',
        'severity',
        'estimated_minutes',
        'estimated_cost_min',
        'estimated_cost_max',
        'repairability_score',
        'affected_component',
    ];

    protected $casts = [
        'estimated_minutes' => 'integer',
        'estimated_cost_min' => 'decimal:2',
        'estimated_cost_max' => 'decimal:2',
        'repairability_score' => 'decimal:1',
    ];

    public function flow(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingFlow::class, 'troubleshooting_flow_id');
    }

    public function causes(): HasMany
    {
        return $this->hasMany(TroubleshootingResultCause::class, 'troubleshooting_result_id')
            ->orderByDesc('probability');
    }

    public function guides(): BelongsToMany
    {
        return $this->belongsToMany(RepairGuide::class, 'troubleshooting_result_guides')
            ->withPivot('priority')
            ->orderByPivot('priority');
    }
}
