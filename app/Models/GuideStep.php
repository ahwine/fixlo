<?php

namespace App\Models;

use App\Support\MediaStorage;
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
        'gallery_images',
        'warning',
    ];

    protected $casts = [
        'gallery_images' => 'array',
    ];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(RepairGuide::class, 'repair_guide_id');
    }

    /**
     * Return deduplicated, resolved image URLs for the 2-column step photo viewer.
     *
     * @return list<string>
     */
    public function resolvedImages(): array
    {
        $raw = [];

        if (! empty($this->image)) {
            $raw[] = $this->image;
        }

        if (is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $extra) {
                if (is_string($extra) && trim($extra) !== '') {
                    $raw[] = trim($extra);
                }
            }
        }

        $urls = [];
        foreach (array_unique($raw) as $path) {
            $url = MediaStorage::url($path);
            if ($url) {
                $urls[] = $url;
            }
        }

        return $urls;
    }
}
