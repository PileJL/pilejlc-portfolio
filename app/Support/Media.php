<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Stores portfolio images on the configured media disk
 * ("public" locally, "r2" / Cloudflare R2 in production).
 * Models keep only the relative path; URLs are built on read.
 */
class Media
{
    /**
     * Folders uploads are stored in (only these are served by the /media route),
     * mapped to the longest side in pixels an upload is shrunk to.
     * Display picture: shown at 144px, so 800px stays sharp on any screen.
     * Certificates: shown up to ~900px wide, so 2000px keeps small text readable.
     */
    public const DIRECTORIES = [
        'display-pictures' => 800,
        'certificates' => 2000,
    ];

    /** WebP quality (0-100); 85 looks the same as the original on screen. */
    private const QUALITY = 85;

    private const MIME_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'bmp' => 'image/bmp',
    ];

    public static function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.media'));
    }

    /**
     * Store an upload, shrunk to the directory's maximum size and converted
     * to WebP (which keeps transparency). Falls back to the original file
     * when it can't be processed, e.g. a GIF or an unsupported format.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $optimized = static::optimize($file, static::DIRECTORIES[$directory] ?? 2000);

        if ($optimized === null) {
            return $file->store($directory, config('filesystems.media'));
        }

        $path = $directory.'/'.Str::random(40).'.webp';
        static::disk()->put($path, $optimized);

        return $path;
    }

    /** Resize and re-encode an image as WebP; null when that isn't possible. */
    private static function optimize(UploadedFile $file, int $maxSize): ?string
    {
        $loader = match ($file->getMimeType()) {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null, // GIFs may be animated; other formats are kept as uploaded
        };

        if ($loader === null || ! \function_exists($loader) || ! \function_exists('imagewebp')) {
            return null;
        }

        try {
            $source = $loader($file->getRealPath());

            if ($source === false) {
                return null;
            }

            $source = static::applyExifOrientation($source, $file);

            $width = imagesx($source);
            $height = imagesy($source);
            $scale = min(1, $maxSize / max($width, $height));
            $newWidth = max(1, (int) round($width * $scale));
            $newHeight = max(1, (int) round($height * $scale));

            // Copy onto a fresh true-colour canvas, keeping transparency.
            $image = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
            imagecopyresampled($image, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            ob_start();
            $encoded = imagewebp($image, null, static::QUALITY);
            $data = ob_get_clean();

            return $encoded && $data !== '' ? $data : null;
        } catch (Throwable) {
            return null;
        }
    }

    /** Phone photos are often stored sideways with an EXIF "rotate me" flag; apply it. */
    private static function applyExifOrientation(\GdImage $image, UploadedFile $file): \GdImage
    {
        if ($file->getMimeType() !== 'image/jpeg' || ! \function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = @exif_read_data($file->getRealPath())['Orientation'] ?? 1;

        $angle = match ((int) $orientation) {
            3 => 180,
            6 => 270, // imagerotate turns counter-clockwise
            8 => 90,
            default => 0,
        };

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Served through our own /media route instead of the disk's URL, so
        // visitors never load from *.r2.dev (blocked by many phone/ISP filters).
        return route('media', ['path' => $path]);
    }

    /**
     * Stream a stored image to the browser. Paths get a random name on
     * upload and are never overwritten, so browsers may cache them forever.
     */
    public static function response(string $path): StreamedResponse
    {
        try {
            $stream = static::disk()->readStream($path);
        } catch (Throwable) {
            $stream = null;
        }

        abort_unless(is_resource($stream), 404);

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => static::MIME_TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http')) {
            return;
        }

        static::disk()->delete($path);
    }
}
