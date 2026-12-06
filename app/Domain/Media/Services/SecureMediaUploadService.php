<?php

namespace App\Domain\Media\Services;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Media\Models\Media;
use App\Models\User;
use finfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

final class SecureMediaUploadService
{
    /** @var array<string, array{ext: string, type: string, maxBytes: int}> */
    private const ALLOWED_MIMES = [
        'image/jpeg' => ['ext' => 'jpg', 'type' => 'image', 'maxBytes' => 10_485_760],
        'image/png' => ['ext' => 'png', 'type' => 'image', 'maxBytes' => 10_485_760],
        'image/webp' => ['ext' => 'webp', 'type' => 'image', 'maxBytes' => 10_485_760],
        'application/pdf' => ['ext' => 'pdf', 'type' => 'document', 'maxBytes' => 26_214_400],
        'audio/mpeg' => ['ext' => 'mp3', 'type' => 'audio', 'maxBytes' => 52_428_800],
        'video/mp4' => ['ext' => 'mp4', 'type' => 'video', 'maxBytes' => 104_857_600],
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * @param  array{rights_status?: string, rights_holder?: string|null, title_ar?: string|null, title_en?: string|null, title_fr?: string|null, alt_ar?: string|null, alt_en?: string|null, alt_fr?: string|null}  $meta
     */
    public function upload(UploadedFile $file, User $uploader, array $meta = []): Media
    {
        $realPath = $file->getRealPath();
        if (! is_string($realPath) || ! is_file($realPath)) {
            throw new InvalidArgumentException('Uploaded file could not be read on server.');
        }

        $bytes = file_get_contents($realPath);
        if ($bytes === false || $bytes === '') {
            throw new InvalidArgumentException('Uploaded file is empty.');
        }

        $detectedMime = (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes) ?: '';
        if (! isset(self::ALLOWED_MIMES[$detectedMime])) {
            throw new InvalidArgumentException("Rejected disallowed or disguised file content ({$detectedMime}).");
        }

        $spec = self::ALLOWED_MIMES[$detectedMime];
        if (strlen($bytes) > $spec['maxBytes']) {
            throw new InvalidArgumentException('File exceeds maximum allowed size for this media type.');
        }

        if ($detectedMime === 'application/pdf' && ! str_starts_with($bytes, '%PDF-')) {
            throw new InvalidArgumentException('Invalid PDF header.');
        }

        $rightsStatus = $meta['rights_status'] ?? Media::RIGHTS_INTERNAL_ONLY;
        if (! in_array($rightsStatus, [Media::RIGHTS_CLEARED_PUBLIC, Media::RIGHTS_INTERNAL_ONLY, Media::RIGHTS_MEMBER_RESTRICTED], true)) {
            $rightsStatus = Media::RIGHTS_INTERNAL_ONLY;
        }

        $cleared = $rightsStatus === Media::RIGHTS_CLEARED_PUBLIC && $uploader->hasPermission('media.clear_rights');
        if ($rightsStatus === Media::RIGHTS_CLEARED_PUBLIC && ! $cleared) {
            $rightsStatus = Media::RIGHTS_INTERNAL_ONLY;
        }

        $disk = $cleared ? 'public_media' : 'private_media';
        $visibility = $cleared ? 'public' : 'private';
        $uuid = (string) Str::uuid();
        $subdir = now()->format('Y/m');
        $storagePath = "{$subdir}/{$uuid}.{$spec['ext']}";

        $width = null;
        $height = null;
        $variants = null;
        $finalBytes = $bytes;

        if ($spec['type'] === 'image') {
            [$finalBytes, $width, $height, $webpBytes] = $this->reencodeAndStripExif($bytes, $spec['ext']);
            if ($webpBytes !== null) {
                $webpPath = "{$subdir}/{$uuid}.webp";
                Storage::disk($disk)->put($webpPath, $webpBytes);
                $variants = ['webp' => $webpPath];
            }
        }

        Storage::disk($disk)->put($storagePath, $finalBytes);

        $media = Media::query()->create([
            'uuid' => $uuid,
            'uploader_id' => $uploader->id,
            'disk' => $disk,
            'visibility' => $visibility,
            'media_type' => $spec['type'],
            'rights_status' => $rightsStatus,
            'rights_holder' => $meta['rights_holder'] ?? null,
            'public_clearance_confirmed' => $cleared,
            'cleared_by' => $cleared ? $uploader->id : null,
            'cleared_at' => $cleared ? now() : null,
            'original_filename' => Str::limit(basename($file->getClientOriginalName()), 240, ''),
            'storage_path' => $storagePath,
            'mime_type' => $detectedMime,
            'extension' => $spec['ext'],
            'size_bytes' => strlen($finalBytes),
            'width' => $width,
            'height' => $height,
            'sha256_hash' => hash('sha256', $finalBytes),
            'variants' => $variants,
        ]);

        foreach (['ar', 'en', 'fr'] as $locale) {
            $title = $meta["title_{$locale}"] ?? pathinfo($media->original_filename, PATHINFO_FILENAME);
            $alt = $meta["alt_{$locale}"] ?? $title;
            $media->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'alt_text' => $alt,
            ]);
        }

        $this->audit->log('media.uploaded', $uploader, $media, null, [
            'mime' => $detectedMime,
            'rights_status' => $rightsStatus,
            'disk' => $disk,
        ]);

        return $media;
    }

    /**
     * Re-encode image with GD to strip EXIF/GPS metadata and generate a WebP variant.
     *
     * @return array{0: string, 1: int|null, 2: int|null, 3: string|null}
     */
    private function reencodeAndStripExif(string $bytes, string $ext): array
    {
        $image = @imagecreatefromstring($bytes);
        if ($image === false) {
            throw new InvalidArgumentException('Image payload failed integrity decoding.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > 8000 || $height > 8000 || $width < 8 || $height < 8) {
            imagedestroy($image);
            throw new InvalidArgumentException('Image dimensions outside permitted bounds.');
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        match ($ext) {
            'png' => imagepng($image, null, 6),
            'webp' => imagewebp($image, null, 85),
            default => imagejpeg($image, null, 88),
        };
        $cleanBytes = (string) ob_get_clean();

        $webpBytes = null;
        if ($ext !== 'webp' && function_exists('imagewebp')) {
            ob_start();
            imagewebp($image, null, 84);
            $webpBytes = (string) ob_get_clean();
        }

        imagedestroy($image);

        return [$cleanBytes, $width, $height, $webpBytes !== '' ? $webpBytes : null];
    }
}
