<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_category_id',
        'brand_id',
        'name',
        'slug',
        'model_number',
        'release_year',
        'description',
        'image',
        'specifications',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'release_year' => 'integer',
        'specifications' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DeviceCategory::class, 'device_category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function problems(): BelongsToMany
    {
        return $this->belongsToMany(Problem::class, 'device_problems')
            ->withPivot('aliases', 'is_active')
            ->withTimestamps();
    }
}
