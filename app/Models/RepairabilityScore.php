<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairabilityScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'component_name',
        'score',
        'reason',
    ];

    protected $casts = [
        'score' => 'decimal:1',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
