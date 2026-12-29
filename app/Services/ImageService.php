<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Compress and convert an uploaded image to WebP format.
     * Max width 1920px (preserving aspect ratio) and 80% quality.
     *
     * @return string Publicly accessible relative storage URL
     */
    public function compressAndConvertToWebp(
        UploadedFile $file,
        string $directory = 'gallery',
        int $maxWidth = 1920,
        int $quality = 80
    ): string {
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            .'_'.time().'_'.Str::random(6).'.webp';

        $storagePath = Storage::disk('public')->path($directory);
        if (! file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $targetPath = $storagePath.DIRECTORY_SEPARATOR.$filename;

        try {
            if (extension_loaded('gd') && function_exists('imagewebp')) {
                $rawContent = file_get_contents($file->getRealPath());
                $srcImage = @imagecreatefromstring($rawContent);

                if ($srcImage !== false) {
                    $origWidth = imagesx($srcImage);
                    $origHeight = imagesy($srcImage);

                    // Resize if wider than maxWidth
                    if ($origWidth > $maxWidth) {
                        $targetWidth = $maxWidth;
                        $targetHeight = (int) round(($origHeight * $maxWidth) / $origWidth);
                    } else {
                        $targetWidth = $origWidth;
                        $targetHeight = $origHeight;
                    }

                    $destImage = imagecreatetruecolor($targetWidth, $targetHeight);

                    // Preserve alpha transparency for PNG / WebP
                    imagealphablending($destImage, false);
                    imagesavealpha($destImage, true);
                    $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
                    imagefilledrectangle($destImage, 0, 0, $targetWidth, $targetHeight, $transparent);

                    imagecopyresampled(
                        $destImage,
                        $srcImage,
                        0, 0, 0, 0,
                        $targetWidth,
                        $targetHeight,
                        $origWidth,
                        $origHeight
                    );

                    // Save as WebP with specified quality
                    imagewebp($destImage, $targetPath, $quality);

                    imagedestroy($srcImage);
                    imagedestroy($destImage);

                    return '/storage/'.$directory.'/'.$filename;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WebP compression failed, falling back to standard store: '.$e->getMessage());
        }

        // Fallback: standard file storage
        $fallbackFilename = 'file_'.time().'_'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $fallbackFilename, 'public');

        return '/storage/'.$path;
    }
}
