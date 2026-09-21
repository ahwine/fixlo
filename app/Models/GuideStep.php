<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuideStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_guide_id',
        'step_number',
        'title',
        'content',
        'image',
        'warning',
    ];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(RepairGuide::class, 'repair_guide_id');
    }
}
