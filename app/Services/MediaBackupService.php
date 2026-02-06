<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class MediaBackupService
{
    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');
        
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Create a media backup.
     *
     * @param string $disk Storage disk name
     * @return Backup|null
     */
    public function createMediaBackup(string $disk = 'public'): ?Backup
    {
        $backup = Backup::create([
            'type' => 'media',
            'name' => 'Media Backup - ' . now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        try {
            $filename = 'media_' . $disk . '_' . now()->format('Y-m-d_His') . '.zip';
            $filepath = $this->backupPath . '/' . $filename;

            $zip = new ZipArchive();
            if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception("Failed to create ZIP archive");
            }

            $storagePath = Storage::disk($disk)->path('');
            $this->addDirectoryToZip($zip, $storagePath, '');

            $zip->close();

            if (!file_exists($filepath)) {
                throw new \Exception("Backup file was not created");
            }

            $size = filesize($filepath);
            
            $backup->update([
                'filename' => $filename,
                'path' => $filepath,
                'size' => $size,
                'status' => 'completed',
                'metadata' => [
                    'disk' => $disk,
                    'files_count' => $zip->numFiles,
                ],
            ]);

            return $backup;
        } catch (\Exception $e) {
            $backup->update([
                'status' => 'failed',
                'metadata' => ['error' => $e->getMessage()],
            ]);
            
            \Log::error('Media backup failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Add directory to ZIP archive recursively.
     */
    protected function addDirectoryToZip(ZipArchive $zip, string $dir, string $zipPath): void
    {
        $files = scandir($dir);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $filePath = $dir . '/' . $file;
            $zipFilePath = $zipPath ? $zipPath . '/' . $file : $file;

            if (is_dir($filePath)) {
                $zip->addEmptyDir($zipFilePath);
                $this->addDirectoryToZip($zip, $filePath, $zipFilePath);
            } else {
                $zip->addFile($filePath, $zipFilePath);
            }
        }
    }

    /**
     * Restore media from backup.
     *
     * @param Backup $backup
     * @param string $disk Storage disk name
     * @return bool
     */
    public function restoreMedia(Backup $backup, string $disk = 'public'): bool
    {
        if (!$backup->fileExists()) {
            throw new \Exception("Backup file not found");
        }

        if ($backup->type !== 'media') {
            throw new \Exception("Backup is not a media backup");
        }

        try {
            $zip = new ZipArchive();
            if ($zip->open($backup->path) !== true) {
                throw new \Exception("Failed to open backup file");
            }

            $storagePath = Storage::disk($disk)->path('');
            
            // Extract to temporary directory first
            $tempDir = sys_get_temp_dir() . '/media_restore_' . time();
            mkdir($tempDir, 0755, true);
            
            $zip->extractTo($tempDir);
            $zip->close();

            // Copy files to storage
            $this->copyDirectory($tempDir, $storagePath);

            // Cleanup
            $this->deleteDirectory($tempDir);

            return true;
        } catch (\Exception $e) {
            \Log::error('Media restore failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Copy directory recursively.
     */
    protected function copyDirectory(string $source, string $destination): void
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $files = scandir($source);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $sourcePath = $source . '/' . $file;
            $destPath = $destination . '/' . $file;

            if (is_dir($sourcePath)) {
                $this->copyDirectory($sourcePath, $destPath);
            } else {
                copy($sourcePath, $destPath);
            }
        }
    }

    /**
     * Delete directory recursively.
     */
    protected function deleteDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }
        
        rmdir($dir);
    }
}
