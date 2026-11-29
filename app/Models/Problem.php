<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Problem extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_category_id',
        'name',
        'slug',
        'short_description',
        'severity_default',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DeviceCategory::class, 'device_category_id');
    }

    public function devices(): BelongsToMany
    {
        return $this->belongsToMany(Device::class, 'device_problems')
            ->withPivot('aliases', 'is_active')
            ->withTimestamps();
    }

    public function repairGuides(): HasMany
    {
        return $this->hasMany(RepairGuide::class);
    }

    public function troubleshootingFlows(): HasMany
    {
        return $this->hasMany(TroubleshootingFlow::class);
    }
}
