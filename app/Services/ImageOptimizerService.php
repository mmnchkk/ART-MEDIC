<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ImageOptimizerService
{
    /**
     * Maximum dimension (width or height) for content images in px.
     */
    public const MAX_DIMENSION = 1920;

    /**
     * JPEG quality (1-100).
     */
    public const JPEG_QUALITY = 82;

    /**
     * WebP quality (1-100).
     */
    public const WEBP_QUALITY = 82;

    /**
     * Optimize an image file in-place or from source to destination.
     * Downscales if larger than max dimension, strips metadata, and optimizes compression.
     *
     * @param string $sourcePath Absolute path to the source image
     * @param string|null $destPath Absolute path to destination (or null to overwrite source)
     * @param int $maxDimension Max width or height
     * @return bool True if processed successfully
     */
    public static function optimizeFile(
        string $sourcePath,
        ?string $destPath = null,
        int $maxDimension = self::MAX_DIMENSION
    ): bool {
        if (!file_exists($sourcePath) || !is_readable($sourcePath)) {
            return false;
        }

        $destPath = $destPath ?? $sourcePath;
        $info = @getimagesize($sourcePath);
        if (!$info) {
            return false;
        }

        [$width, $height, $imageType] = $info;

        // Supported types
        $supportedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
        if (!in_array($imageType, $supportedTypes, true)) {
            return false;
        }

        // Detect real image resource according to MIME/type
        $image = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : null,
            default => null,
        };

        if (!$image) {
            return false;
        }

        // Fix EXIF orientation if JPEG
        if ($imageType === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sourcePath);
            if (!empty($exif['Orientation'])) {
                $image = match ($exif['Orientation']) {
                    3 => imagerotate($image, 180, 0),
                    6 => imagerotate($image, -90, 0),
                    8 => imagerotate($image, 90, 0),
                    default => $image,
                };
                $width = imagesx($image);
                $height = imagesy($image);
            }
        }

        // Calculate resize dimensions if needed
        $needsResize = ($width > $maxDimension || $height > $maxDimension);
        if ($needsResize) {
            $ratio = min($maxDimension / $width, $maxDimension / $height);
            $newWidth = (int) max(1, round($width * $ratio));
            $newHeight = (int) max(1, round($height * $ratio));

            $resized = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG / WebP
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            $image = $resized;
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'opt_img_');

        // Check target extension based on destination filename
        $ext = strtolower(pathinfo($destPath, PATHINFO_EXTENSION));

        if ($imageType === IMAGETYPE_PNG) {
            if ($ext === 'jpg' || $ext === 'jpeg') {
                $targetFormat = 'jpeg';
            } else {
                $targetFormat = 'png';
            }
        } elseif ($imageType === IMAGETYPE_WEBP || $ext === 'webp') {
            $targetFormat = 'webp';
        } else {
            $targetFormat = 'jpeg';
        }

        if ($targetFormat === 'jpeg') {
            // Flatten alpha onto white background if needed
            $w = imagesx($image);
            $h = imagesy($image);
            $flattened = imagecreatetruecolor($w, $h);
            $white = imagecolorallocate($flattened, 255, 255, 255);
            imagefilledrectangle($flattened, 0, 0, $w, $h, $white);
            imagecopy($flattened, $image, 0, 0, 0, 0, $w, $h);
            imagejpeg($flattened, $tmpFile, self::JPEG_QUALITY);
        } elseif ($targetFormat === 'webp' && function_exists('imagewebp')) {
            imagewebp($image, $tmpFile, self::WEBP_QUALITY);
        } else {
            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagepng($image, $tmpFile, 7);
        }

        $originalSize = filesize($sourcePath);
        $newSize = @filesize($tmpFile);

        if ($newSize && ($needsResize || $newSize < $originalSize || $destPath !== $sourcePath)) {
            @copy($tmpFile, $destPath);
            @unlink($tmpFile);
            return true;
        }

        if (file_exists($tmpFile)) {
            @unlink($tmpFile);
        }

        if ($destPath !== $sourcePath && !file_exists($destPath)) {
            @copy($sourcePath, $destPath);
        }

        return true;
    }

    /**
     * Hook into Filament FileUpload upload or saving process.
     * Takes an UploadedFile or file path and compresses it in-place.
     */
    public static function optimizeUploadedFile(UploadedFile|string $file, int $maxDimension = self::MAX_DIMENSION): void
    {
        $realPath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        if ($realPath && file_exists($realPath)) {
            try {
                self::optimizeFile($realPath, null, $maxDimension);
            } catch (\Throwable $e) {
                Log::warning('Image optimization failed: ' . $e->getMessage(), ['path' => $realPath]);
            }
        }
    }
}
