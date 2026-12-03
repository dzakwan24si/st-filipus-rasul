<?php

namespace App\Support;

use App\Models\GalleryItem;
use App\Models\KasTransaction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function galleryUrl(GalleryItem $item): ?string
    {
        $val = (string) ($item->image ?? '');
        if ($val === '') {
            return null;
        }

        if ($val === '__db__' || str_starts_with($val, 'data:image/')) {
            return route('media.galeri', [
                'id' => $item->id,
                'v' => $item->updated_at?->timestamp ?? 1,
            ]);
        }

        return self::url($val);
    }

    public static function settingUrl(array $settings, string $key, string $fallback = ''): ?string
    {
        $val = (string) ($settings[$key] ?? '');
        if ($val === '') {
            return $fallback !== '' ? self::url($fallback) : null;
        }

        if (str_starts_with($val, '__db__') || str_starts_with($val, 'data:image/')) {
            $ver = str_starts_with($val, '__db__:') ? substr($val, 7) : substr(md5($val), 0, 10);

            return route('media.setting', ['key' => $key, 'v' => $ver]);
        }

        return self::url($val);
    }

    public static function kasBuktiUrl(KasTransaction $tx): ?string
    {
        $val = (string) ($tx->bukti_transaksi ?? '');
        if ($val === '') {
            return null;
        }

        if ($val === '__db__' || str_starts_with($val, 'data:image/')) {
            return route('admin.kas.bukti', [
                'kasTransaction' => $tx->id,
                'v' => $tx->updated_at?->timestamp ?? 1,
            ]);
        }

        return self::url($val);
    }

    /**
     * Resolve public URL for stored image path, static public asset, external URL, or Data URI.
     */
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (
            str_starts_with($path, 'data:image/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
        ) {
            return $path;
        }

        $trimmed = ltrim($path, '/');

        if (file_exists(public_path('images/' . $trimmed))) {
            return asset('images/' . $trimmed);
        }

        // Fallback to optimized WebP version if legacy .png/.jpg path is stored
        $webpRelative = preg_replace('/\.(png|jpe?g)$/i', '.webp', $trimmed);
        if ($webpRelative && file_exists(public_path('images/' . $webpRelative))) {
            return asset('images/' . $webpRelative);
        }

        if (file_exists(public_path($trimmed))) {
            return asset($trimmed);
        }

        return asset('storage/' . $trimmed);
    }

    /**
     * Store uploaded image as Base64 Data URI in database mode (e.g. Vercel)
     * or on the public filesystem disk in standard local/VPS mode.
     */
    public static function storeImage(UploadedFile $file, string $directory): string
    {
        $driver = config('filesystems.media_storage', 'local');

        if ($driver !== 'database') {
            return $file->store($directory, 'public');
        }

        return self::encodeCompressedDataUri($file);
    }

    /**
     * Delete a locally stored file when replaced or removed. Ignores Data URIs and seeded static assets.
     */
    public static function delete(?string $path, string $prefix = ''): void
    {
        if (
            $path === null
            || $path === ''
            || str_starts_with($path, 'data:image/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
        ) {
            return;
        }

        if ($prefix !== '' && ! str_starts_with($path, $prefix)) {
            return;
        }

        // Preserve shared static assets in public/images
        if (file_exists(public_path('images/' . ltrim($path, '/')))) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Compress and resize image via PHP GD (max 1400px wide) into a Base64 Data URI
     * so TiDB rows and page payloads stay lightweight.
     */
    private static function encodeCompressedDataUri(UploadedFile $file): string
    {
        $raw = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';

        if ($raw === false) {
            return '';
        }

        if (! function_exists('imagecreatefromstring') || $mime === 'image/svg+xml') {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $maxWidth = 1400;

        $target = $src;
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($mime === 'image/png' || $mime === 'image/webp') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($src);
            $target = $resized;
        }

        ob_start();
        $outMime = 'image/jpeg';
        if ($mime === 'image/png' && function_exists('imagewebp')) {
            imagewebp($target, null, 82);
            $outMime = 'image/webp';
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            imagewebp($target, null, 82);
            $outMime = 'image/webp';
        } else {
            imagejpeg($target, null, 82);
        }
        $encoded = ob_get_clean();
        imagedestroy($target);

        if ($encoded === false || $encoded === '') {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        return 'data:' . $outMime . ';base64,' . base64_encode($encoded);
    }
}
