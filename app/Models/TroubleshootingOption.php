<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TroubleshootingOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'troubleshooting_question_id',
        'label',
        'value',
        'next_question_id',
        'weight',
    ];

    protected $casts = [
        'weight' => 'array',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingQuestion::class, 'troubleshooting_question_id');
    }

    public function nextQuestion(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingQuestion::class, 'next_question_id');
    }
}
