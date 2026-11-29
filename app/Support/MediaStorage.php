<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    /**
     * Store an uploaded image on the public disk using POSIX-normalized relative paths
     * so records work consistently on both Windows and Linux.
     */
    public static function storeImage(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        self::delete($previousPath);

        $normalizedDir = trim(str_replace('\\', '/', $directory), '/');
        $storedPath = $file->store($normalizedDir, 'public');

        return str_replace('\\', '/', $storedPath);
    }

    /**
     * Delete a stored image on the public disk if it is a local storage path.
     */
    public static function delete(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }

    /**
     * Resolve a public URL for a stored image or return null when absent.
     */
    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $normalized = str_replace('\\', '/', trim($path));

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return $normalized;
        }

        $trimmed = ltrim($normalized, '/');

        if (str_starts_with($trimmed, 'images/')) {
            return asset($trimmed);
        }

        if (str_starts_with($trimmed, 'storage/')) {
            return asset($trimmed);
        }

        return route('media.show', ['path' => $trimmed]);
    }
}
