<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TroubleshootingQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'troubleshooting_flow_id',
        'question_text',
        'question_type',
        'order_index',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function flow(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingFlow::class, 'troubleshooting_flow_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(TroubleshootingOption::class);
    }
}
