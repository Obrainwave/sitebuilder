<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileSecurityService
{
    /**
     * Allowed MIME types for images
     */
    protected array $allowedImageMimes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
    ];

    /**
     * Allowed MIME types for documents
     */
    protected array $allowedDocumentMimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    /**
     * Allowed MIME types for videos
     */
    protected array $allowedVideoMimes = [
        'video/mp4',
        'video/webm',
        'video/ogg',
    ];

    /**
     * Dangerous file extensions
     */
    protected array $dangerousExtensions = [
        'php', 'php3', 'php4', 'php5', 'phtml', 'exe', 'bat', 'cmd', 'com', 'scr',
        'vbs', 'js', 'jar', 'sh', 'bin', 'dll', 'app', 'deb', 'rpm',
    ];

    /**
     * Scan uploaded file for security threats.
     *
     * @param UploadedFile $file
     * @param string $type 'image' or 'document' or 'any'
     * @return array ['safe' => bool, 'message' => string]
     */
    public function scanFile(UploadedFile $file, string $type = 'any'): array
    {
        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (in_array($extension, $this->dangerousExtensions)) {
            return [
                'safe' => false,
                'message' => 'File type not allowed for security reasons.',
            ];
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        
        if ($type === 'image') {
            if (!in_array($mimeType, $this->allowedImageMimes)) {
                return [
                    'safe' => false,
                    'message' => 'Invalid image file type. Allowed: JPEG, PNG, GIF, WebP, SVG.',
                ];

            }
        } elseif ($type === 'video') {
            if (!in_array($mimeType, $this->allowedVideoMimes)) {
                return [
                    'safe' => false,
                    'message' => 'Invalid video file type. Allowed: MP4, WebM, OGG.',
                ];
            }
        } elseif ($type === 'media') {
             if (!in_array($mimeType, $this->allowedImageMimes) && !in_array($mimeType, $this->allowedVideoMimes)) {
                return [
                    'safe' => false,
                    'message' => 'Invalid file type. Allowed: Images (JPEG, PNG, GIF, WebP, SVG) or Videos (MP4, WebM, OGG).',
                ];
            }
        } elseif ($type === 'document') {
            if (!in_array($mimeType, $this->allowedDocumentMimes)) {
                return [
                    'safe' => false,
                    'message' => 'Invalid document file type.',
                ];
            }
        }

        // Check file size (max 20MB for general files, 10MB for images, 100MB for videos)
        if ($type === 'image') {
            $maxSize = 10240; // 10MB
        } elseif ($type === 'video' || ($type === 'media' && in_array($mimeType, $this->allowedVideoMimes))) {
            $maxSize = 102400; // 100MB
        } else {
            $maxSize = 20480; // 20MB
        }
        if ($file->getSize() > $maxSize * 1024) {
            return [
                'safe' => false,
                'message' => "File size exceeds maximum allowed size ({$maxSize}KB).",
            ];
        }

        // Check for double extensions (e.g., file.php.jpg)
        $filename = $file->getClientOriginalName();
        $parts = explode('.', $filename);
        if (count($parts) > 2) {
            $secondLast = strtolower($parts[count($parts) - 2]);
            if (in_array($secondLast, $this->dangerousExtensions)) {
                return [
                    'safe' => false,
                    'message' => 'Suspicious file name detected.',
                ];
            }
        }

        // Basic content validation for images
        if ($type === 'image' && in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
            $imageInfo = @getimagesize($file->getRealPath());
            if ($imageInfo === false) {
                return [
                    'safe' => false,
                    'message' => 'Invalid or corrupted image file.',
                ];
            }
        }

        // Check for embedded scripts in file content (basic check)
        if ($this->containsSuspiciousContent($file)) {
            return [
                'safe' => false,
                'message' => 'File contains suspicious content.',
            ];
        }

        return [
            'safe' => true,
            'message' => 'File passed security checks.',
        ];
    }

    /**
     * Check if file contains suspicious content.
     */
    protected function containsSuspiciousContent(UploadedFile $file): bool
    {
        // Read first 1KB of file
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return true; // Can't read file, consider it suspicious
        }

        $content = fread($handle, 1024);
        fclose($handle);

        // Check for PHP tags
        $suspiciousPatterns = [
            '/<\?php/i',
            '/<\?=/i',
            '/<script/i',
            '/javascript:/i',
            '/vbscript:/i',
            '/onload=/i',
            '/onerror=/i',
        ];

        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                Log::warning('Suspicious content detected in file upload', [
                    'file' => $file->getClientOriginalName(),
                    'pattern' => $pattern,
                ]);
                return true;
            }
        }

        return false;
    }

    /**
     * Validate file name for security.
     */
    public function validateFileName(string $filename): bool
    {
        // Remove any path components
        $filename = basename($filename);

        // Check for directory traversal
        if (strpos($filename, '..') !== false || strpos($filename, '/') !== false || strpos($filename, '\\') !== false) {
            return false;
        }

        // Check length
        if (strlen($filename) > 255) {
            return false;
        }

        return true;
    }

    /**
     * Sanitize file name.
     */
    public function sanitizeFileName(string $filename): string
    {
        // Remove path components
        $filename = basename($filename);

        // Remove any non-alphanumeric characters except dots, hyphens, and underscores
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

        // Remove multiple consecutive dots
        $filename = preg_replace('/\.{2,}/', '.', $filename);

        // Ensure it doesn't start or end with a dot
        $filename = trim($filename, '.');

        return $filename;
    }
}
