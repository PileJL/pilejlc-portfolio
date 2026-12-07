<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Stores portfolio images on the configured media disk
 * ("public" locally, "r2" / Cloudflare R2 in production).
 * Models keep only the relative path; URLs are built on read.
 */
class Media
{
    public static function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.media'));
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, config('filesystems.media'));
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return static::disk()->url($path);
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http')) {
            return;
        }

        static::disk()->delete($path);
    }
}
