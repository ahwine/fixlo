<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RepairGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'problem_id',
        'title',
        'slug',
        'summary',
        'difficulty',
        'estimated_minutes',
        'risk_level',
        'prerequisites',
        'warnings',
        'status',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function problem(): BelongsTo
    {
        return $this->belongsTo(Problem::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(GuideStep::class)->orderBy('step_number');
    }

    public function tools(): BelongsToMany
    {
        return $this->belongsToMany(Tool::class, 'guide_tools')
            ->withPivot('quantity', 'required', 'notes');
    }

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class, 'guide_parts')
            ->withPivot('quantity', 'required', 'notes');
    }
}
