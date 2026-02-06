<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use App\Services\MediaBackupService;
use Illuminate\Console\Command;

class CreateBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:create {type? : Type of backup (database, media, all)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup (database, media, or all)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type') ?? 'all';

        if ($type === 'database' || $type === 'all') {
            $this->info('Creating database backup...');
            $backupService = new BackupService();
            $backup = $backupService->createDatabaseBackup();
            
            if ($backup && $backup->status === 'completed') {
                $this->info("Database backup created: {$backup->filename} ({$backup->formatted_size})");
            } else {
                $this->error('Database backup failed.');
            }
        }

        if ($type === 'media' || $type === 'all') {
            $this->info('Creating media backup...');
            $mediaService = new MediaBackupService();
            $backup = $mediaService->createMediaBackup();
            
            if ($backup && $backup->status === 'completed') {
                $this->info("Media backup created: {$backup->filename} ({$backup->formatted_size})");
            } else {
                $this->error('Media backup failed.');
            }
        }

        // Cleanup old backups (keep last 10)
        if ($type === 'database' || $type === 'all') {
            $backupService = new BackupService();
            $backupService->cleanupOldBackups('database', 10);
        }

        if ($type === 'media' || $type === 'all') {
            $backupService = new BackupService();
            $backupService->cleanupOldBackups('media', 10);
        }

        return Command::SUCCESS;
    }
}
