<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BackupService
{
    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');
        
        // Create backup directory if it doesn't exist
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Create a database backup.
     *
     * @param string|null $connection Database connection name
     * @return Backup|null
     */
    public function createDatabaseBackup(?string $connection = null): ?Backup
    {
        $connection = $connection ?? config('database.default');
        $config = config("database.connections.{$connection}");
        
        $backup = Backup::create([
            'type' => 'database',
            'name' => 'Database Backup - ' . now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        try {
            $filename = 'database_' . $connection . '_' . now()->format('Y-m-d_His') . '.sql';
            $filepath = $this->backupPath . '/' . $filename;

            if ($config['driver'] === 'mysql' || $config['driver'] === 'mariadb') {
                $this->backupMySQL($config, $filepath);
            } elseif ($config['driver'] === 'sqlite') {
                $this->backupSQLite($config, $filepath);
            } else {
                throw new \Exception("Unsupported database driver: {$config['driver']}");
            }

            $size = filesize($filepath);
            
            $backup->update([
                'filename' => $filename,
                'path' => $filepath,
                'size' => $size,
                'status' => 'completed',
                'metadata' => [
                    'connection' => $connection,
                    'driver' => $config['driver'],
                    'database' => $config['database'] ?? null,
                ],
            ]);

            return $backup;
        } catch (\Exception $e) {
            $backup->update([
                'status' => 'failed',
                'metadata' => ['error' => $e->getMessage()],
            ]);
            
            \Log::error('Database backup failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Backup MySQL/MariaDB database.
     */
    protected function backupMySQL(array $config, string $filepath): void
    {
        $host = $config['host'];
        $port = $config['port'] ?? 3306;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        // Use mysqldump if available
        $command = sprintf(
            'mysqldump -h %s -P %s -u %s %s %s > %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $password ? '-p' . escapeshellarg($password) : '',
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("mysqldump failed with return code: {$returnCode}");
        }

        if (!file_exists($filepath) || filesize($filepath) === 0) {
            throw new \Exception("Backup file was not created or is empty");
        }
    }

    /**
     * Backup SQLite database.
     */
    protected function backupSQLite(array $config, string $filepath): void
    {
        $database = $config['database'];
        
        if (!file_exists($database)) {
            throw new \Exception("Database file not found: {$database}");
        }

        // Copy SQLite file
        if (!copy($database, $filepath)) {
            throw new \Exception("Failed to copy SQLite database file");
        }
    }

    /**
     * Restore database from backup.
     *
     * @param Backup $backup
     * @param string|null $connection
     * @return bool
     */
    public function restoreDatabase(Backup $backup, ?string $connection = null): bool
    {
        if (!$backup->fileExists()) {
            throw new \Exception("Backup file not found");
        }

        if ($backup->type !== 'database') {
            throw new \Exception("Backup is not a database backup");
        }

        $connection = $connection ?? $backup->metadata['connection'] ?? config('database.default');
        $config = config("database.connections.{$connection}");

        try {
            if ($config['driver'] === 'mysql' || $config['driver'] === 'mariadb') {
                $this->restoreMySQL($config, $backup->path);
            } elseif ($config['driver'] === 'sqlite') {
                $this->restoreSQLite($config, $backup->path);
            } else {
                throw new \Exception("Unsupported database driver: {$config['driver']}");
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Database restore failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Restore MySQL/MariaDB database.
     */
    protected function restoreMySQL(array $config, string $filepath): void
    {
        $host = $config['host'];
        $port = $config['port'] ?? 3306;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $command = sprintf(
            'mysql -h %s -P %s -u %s %s %s < %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $password ? '-p' . escapeshellarg($password) : '',
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("mysql restore failed with return code: {$returnCode}");
        }
    }

    /**
     * Restore SQLite database.
     */
    protected function restoreSQLite(array $config, string $filepath): void
    {
        $database = $config['database'];
        
        // Backup current database first
        $backupName = $database . '.backup.' . time();
        if (file_exists($database)) {
            copy($database, $backupName);
        }

        // Restore from backup
        if (!copy($filepath, $database)) {
            throw new \Exception("Failed to restore SQLite database");
        }
    }

    /**
     * Delete old backups (keep only last N backups).
     *
     * @param string $type Backup type
     * @param int $keep Number of backups to keep
     */
    public function cleanupOldBackups(string $type, int $keep = 10): void
    {
        $backups = Backup::where('type', $type)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->skip($keep)
            ->get();

        foreach ($backups as $backup) {
            if ($backup->fileExists()) {
                @unlink($backup->path);
            }
            $backup->delete();
        }
    }
}
