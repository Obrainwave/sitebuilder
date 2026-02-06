<?php

namespace App\Services;

use App\Models\Backup;
use App\Models\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class RestoreService
{
    /**
     * Restore a backup.
     *
     * @param Backup $backup
     * @param array $options Restore options
     * @return bool
     */
    public function restore(Backup $backup, array $options = []): bool
    {
        if (!$backup->fileExists()) {
            throw new \Exception("Backup file not found");
        }

        switch ($backup->type) {
            case 'database':
                $backupService = new BackupService();
                return $backupService->restoreDatabase($backup);
                
            case 'media':
                $mediaService = new MediaBackupService();
                $disk = $options['disk'] ?? 'public';
                return $mediaService->restoreMedia($backup, $disk);
                
            case 'website':
                return $this->restoreWebsite($backup, $options);
                
            default:
                throw new \Exception("Unknown backup type: {$backup->type}");
        }
    }

    /**
     * Restore website from export.
     *
     * @param Backup $backup
     * @param array $options
     * @return bool
     */
    protected function restoreWebsite(Backup $backup, array $options = []): bool
    {
        try {
            $zip = new ZipArchive();
            if ($zip->open($backup->path) !== true) {
                throw new \Exception("Failed to open backup file");
            }

            // Extract website data
            $websiteDataJson = $zip->getFromName('website_data.json');
            if (!$websiteDataJson) {
                throw new \Exception("Website data not found in backup");
            }

            $websiteData = json_decode($websiteDataJson, true);
            if (!$websiteData) {
                throw new \Exception("Invalid website data format");
            }

            // Extract to temporary directory
            $tempDir = sys_get_temp_dir() . '/website_restore_' . time();
            mkdir($tempDir, 0755, true);
            $zip->extractTo($tempDir);
            $zip->close();

            // Restore website data
            $this->restoreWebsiteData($websiteData, $options);

            // Restore media files
            $mediaDir = $tempDir . '/media';
            if (is_dir($mediaDir)) {
                $this->restoreWebsiteMedia($mediaDir);
            }

            // Cleanup
            $this->deleteDirectory($tempDir);

            return true;
        } catch (\Exception $e) {
            \Log::error('Website restore failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Restore website data to database.
     */
    protected function restoreWebsiteData(array $data, array $options): void
    {
        DB::beginTransaction();
        
        try {
            // Determine if we should create new website or update existing
            $createNew = $options['create_new'] ?? false;
            $targetWebsiteId = $options['website_id'] ?? null;

            if ($createNew || !$targetWebsiteId) {
                // Create new website
                $website = Website::create($data['website']);
                $targetWebsiteId = $website->id;
            } else {
                // Update existing website
                $website = Website::findOrFail($targetWebsiteId);
                $website->update($data['website']);
            }

            // Restore page content
            if (isset($data['page_content'])) {
                foreach ($data['page_content'] as $pageContentData) {
                    $pageContentData['website_id'] = $targetWebsiteId;
                    DB::table('page_content')->updateOrInsert(
                        [
                            'website_id' => $targetWebsiteId,
                            'theme_page_id' => $pageContentData['theme_page_id'],
                        ],
                        $pageContentData
                    );
                }
            }

            // Restore SEO metadata
            if (isset($data['seo_metadata'])) {
                foreach ($data['seo_metadata'] as $seoData) {
                    $seoData['website_id'] = $targetWebsiteId;
                    DB::table('seo_metadata')->updateOrInsert(
                        [
                            'website_id' => $targetWebsiteId,
                            'theme_page_id' => $seoData['theme_page_id'],
                        ],
                        $seoData
                    );
                }
            }

            // Restore forms
            if (isset($data['forms'])) {
                foreach ($data['forms'] as $formData) {
                    $formData['website_id'] = $targetWebsiteId;
                    DB::table('forms')->updateOrInsert(
                        [
                            'website_id' => $targetWebsiteId,
                            'slug' => $formData['slug'],
                        ],
                        $formData
                    );
                }
            }

            // Restore settings
            if (isset($data['settings']) && $data['settings']) {
                $settingsData = $data['settings'];
                $settingsData['website_id'] = $targetWebsiteId;
                DB::table('website_settings')->updateOrInsert(
                    ['website_id' => $targetWebsiteId],
                    $settingsData
                );
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Restore website media files.
     */
    protected function restoreWebsiteMedia(string $mediaDir): void
    {
        $storagePath = storage_path('app/public');
        
        $this->copyDirectory($mediaDir, $storagePath);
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
                $destDir = dirname($destPath);
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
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
