<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageOptimizationService
{
    /**
     * Check if GD extension is available.
     */
    protected function isGdAvailable(): bool
    {
        return extension_loaded('gd');
    }

    /**
     * Optimize and store an uploaded image.
     *
     * @param UploadedFile $file
     * @param string $path Storage path
     * @param string $disk Storage disk
     * @param array $options ['maxWidth' => int, 'maxHeight' => int, 'quality' => int, 'format' => string]
     * @return string|false Storage path or false on failure
     */
    public function optimizeAndStore(UploadedFile $file, string $path, string $disk = 'public', array $options = [])
    {
        if (!$this->isGdAvailable()) {
            // Fallback: store original file if GD is not available
            \Log::warning('GD extension not available, storing original file');
            return $file->store($path, $disk);
        }

        try {
            $maxWidth = $options['maxWidth'] ?? 1920;
            $maxHeight = $options['maxHeight'] ?? 1080;
            $quality = $options['quality'] ?? 85;
            $format = $options['format'] ?? null;

            $sourcePath = $file->getRealPath();
            $mimeType = $file->getMimeType();
            
            // Get image info
            $imageInfo = @getimagesize($sourcePath);
            if ($imageInfo === false) {
                return $file->store($path, $disk);
            }

            [$originalWidth, $originalHeight, $imageType] = $imageInfo;

            // Create image resource based on type
            $sourceImage = match($imageType) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
                IMAGETYPE_GIF => imagecreatefromgif($sourcePath),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($sourcePath) : null,
                default => null,
            };

            if (!$sourceImage) {
                return $file->store($path, $disk);
            }

            // Calculate new dimensions
            $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight, 1);
            $newWidth = (int)($originalWidth * $ratio);
            $newHeight = (int)($originalHeight * $ratio);

            // Create resized image
            $newImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG and GIF
            if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_GIF) {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
            }

            // Resize
            imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

            // Determine output format
            if ($format && in_array($format, ['jpg', 'jpeg', 'png', 'webp'])) {
                $extension = $format === 'jpeg' ? 'jpg' : $format;
            } elseif (function_exists('imagewebp') && ($mimeType === 'image/jpeg' || $mimeType === 'image/png')) {
                $extension = 'webp';
                $format = 'webp';
            } else {
                $extension = $file->getClientOriginalExtension();
                $format = $extension;
            }

            // Generate unique filename
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = \Str::slug($filename) . '_' . time() . '.' . $extension;
            $fullPath = $path . '/' . $filename;
            $tempPath = sys_get_temp_dir() . '/' . $filename;

            // Save to temp file
            $saved = match($format) {
                'jpg', 'jpeg' => imagejpeg($newImage, $tempPath, $quality),
                'png' => imagepng($newImage, $tempPath, 9),
                'webp' => function_exists('imagewebp') ? imagewebp($newImage, $tempPath, $quality) : false,
                'gif' => imagegif($newImage, $tempPath),
                default => false,
            };

            // Clean up
            imagedestroy($sourceImage);
            imagedestroy($newImage);

            if ($saved && file_exists($tempPath)) {
                // Store in Laravel storage
                Storage::disk($disk)->put($fullPath, file_get_contents($tempPath));
                unlink($tempPath);
                return $fullPath;
            }

            return $file->store($path, $disk);
        } catch (\Exception $e) {
            \Log::error('Image optimization failed: ' . $e->getMessage(), [
                'file' => $file->getClientOriginalName(),
                'path' => $path,
            ]);

            // Fallback: store original file
            return $file->store($path, $disk);
        }
    }

    /**
     * Create thumbnail from image.
     *
     * @param string $imagePath Storage path to image
     * @param string $disk Storage disk
     * @param int $width Thumbnail width
     * @param int $height Thumbnail height
     * @return string|false Thumbnail path or false on failure
     */
    public function createThumbnail(string $imagePath, string $disk = 'public', int $width = 300, int $height = 300)
    {
        if (!$this->isGdAvailable()) {
            return false;
        }

        try {
            $fullPath = Storage::disk($disk)->path($imagePath);
            
            if (!file_exists($fullPath)) {
                return false;
            }

            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo === false) {
                return false;
            }

            [$originalWidth, $originalHeight, $imageType] = $imageInfo;

            // Create image resource
            $sourceImage = match($imageType) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($fullPath),
                IMAGETYPE_PNG => imagecreatefrompng($fullPath),
                IMAGETYPE_GIF => imagecreatefromgif($fullPath),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($fullPath) : null,
                default => null,
            };

            if (!$sourceImage) {
                return false;
            }

            // Calculate crop dimensions (center crop)
            $ratio = max($width / $originalWidth, $height / $originalHeight);
            $cropWidth = (int)($width / $ratio);
            $cropHeight = (int)($height / $ratio);
            $cropX = (int)(($originalWidth - $cropWidth) / 2);
            $cropY = (int)(($originalHeight - $cropHeight) / 2);

            // Create thumbnail
            $thumbnail = imagecreatetruecolor($width, $height);
            
            if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_GIF) {
                imagealphablending($thumbnail, false);
                imagesavealpha($thumbnail, true);
            }

            imagecopyresampled($thumbnail, $sourceImage, 0, 0, $cropX, $cropY, $width, $height, $cropWidth, $cropHeight);

            // Generate thumbnail path
            $pathInfo = pathinfo($imagePath);
            $thumbnailDir = $pathInfo['dirname'] . '/thumbs';
            $thumbnailPath = $thumbnailDir . '/' . $pathInfo['filename'] . '_thumb.webp';

            // Create thumbs directory if it doesn't exist
            $thumbFullDir = Storage::disk($disk)->path($thumbnailDir);
            if (!is_dir($thumbFullDir)) {
                mkdir($thumbFullDir, 0755, true);
            }

            // Save thumbnail
            $tempPath = sys_get_temp_dir() . '/thumb_' . time() . '.webp';
            if (function_exists('imagewebp') && imagewebp($thumbnail, $tempPath, 80)) {
                Storage::disk($disk)->put($thumbnailPath, file_get_contents($tempPath));
                unlink($tempPath);
            } else {
                // Fallback to JPEG
                $thumbnailPath = $thumbnailDir . '/' . $pathInfo['filename'] . '_thumb.jpg';
                $tempPath = sys_get_temp_dir() . '/thumb_' . time() . '.jpg';
                imagejpeg($thumbnail, $tempPath, 80);
                Storage::disk($disk)->put($thumbnailPath, file_get_contents($tempPath));
                unlink($tempPath);
            }

            // Clean up
            imagedestroy($sourceImage);
            imagedestroy($thumbnail);

            return $thumbnailPath;
        } catch (\Exception $e) {
            \Log::error('Thumbnail creation failed: ' . $e->getMessage(), [
                'image_path' => $imagePath,
            ]);
            return false;
        }
    }

    /**
     * Get optimized image URL with lazy loading attributes.
     *
     * @param string $imagePath Storage path
     * @param string $disk Storage disk
     * @param bool $lazyLoad Add lazy loading
     * @return array ['url' => string, 'attributes' => array]
     */
    public function getOptimizedImageData(string $imagePath, string $disk = 'public', bool $lazyLoad = true): array
    {
        $url = Storage::disk($disk)->url($imagePath);
        
        $attributes = [];
        if ($lazyLoad) {
            $attributes['loading'] = 'lazy';
            $attributes['decoding'] = 'async';
        }

        // Try to get thumbnail for placeholder
        $pathInfo = pathinfo($imagePath);
        $thumbnailPath = $pathInfo['dirname'] . '/thumbs/' . $pathInfo['filename'] . '_thumb.' . ($pathInfo['extension'] ?? 'webp');
        
        if (Storage::disk($disk)->exists($thumbnailPath)) {
            $attributes['data-thumbnail'] = Storage::disk($disk)->url($thumbnailPath);
        }

        return [
            'url' => $url,
            'attributes' => $attributes,
        ];
    }
}
