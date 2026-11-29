<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TroubleshootingResultCause extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = [
        'troubleshooting_result_id',
        'cause_name',
        'probability',
        'description',
    ];

    public function result(): BelongsTo
    {
        return $this->belongsTo(TroubleshootingResult::class, 'troubleshooting_result_id');
    }
}
