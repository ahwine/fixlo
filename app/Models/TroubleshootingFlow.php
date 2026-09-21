<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TroubleshootingFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_category_id',
        'device_id',
        'problem_id',
        'name',
        'slug',
        'description',
        'status',
    ];

    public function deviceCategory(): BelongsTo
    {
        return $this->belongsTo(DeviceCategory::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function problem(): BelongsTo
    {
        return $this->belongsTo(Problem::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(TroubleshootingQuestion::class)->orderBy('order_index');
    }

    public function results(): HasMany
    {
        return $this->hasMany(TroubleshootingResult::class);
    }
}
