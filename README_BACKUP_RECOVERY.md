# Backup & Recovery System

## Overview

The backup and recovery system provides comprehensive backup solutions for databases, media files, and individual website exports with restore capabilities.

## Features

### 1. Database Backups
- **Automatic Backups**: Scheduled daily at 2:00 AM UTC
- **Manual Backups**: Create on-demand via admin panel
- **Supported Databases**: MySQL, MariaDB, SQLite
- **Backup Format**: SQL dump files
- **Retention**: Keeps last 10 backups automatically

### 2. Media Backups
- **Automatic Backups**: Scheduled weekly on Sundays at 3:00 AM UTC
- **Manual Backups**: Create on-demand via admin panel
- **Backup Format**: ZIP archive
- **Includes**: All files from public storage disk
- **Retention**: Keeps last 10 backups automatically

### 3. Website Exports
- **Export Format**: ZIP archive containing:
  - Website data (JSON)
  - Page content
  - SEO metadata
  - Forms and submissions
  - Website settings
  - All associated media files
- **Use Cases**: 
  - Migration between servers
  - Creating backups of specific websites
  - Transferring websites to new owners

### 4. Restore System
- **Database Restore**: Restore from SQL backup files
- **Media Restore**: Restore media files from ZIP archives
- **Website Restore**: Restore complete website from export
- **Safety**: Requires confirmation before restore
- **Options**: Create new website or restore to existing

## Usage

### Creating Backups

#### Via Admin Panel
1. Navigate to **Admin → Backups**
2. Click the appropriate backup button:
   - **Database Backup**: Creates database backup
   - **Media Backup**: Creates media backup
   - **Export Website**: Export a specific website (from website detail page)

#### Via Command Line
```bash
# Create database backup
php artisan backup:create database

# Create media backup
php artisan backup:create media

# Create both
php artisan backup:create all
```

### Downloading Backups
1. Go to **Admin → Backups**
2. Click the download icon on any completed backup
3. Backup file will be downloaded to your computer

### Restoring Backups

#### Database Restore
1. Go to **Admin → Backups**
2. Find the database backup you want to restore
3. Click the restore icon
4. Confirm the restore action
5. Database will be restored from the backup

#### Media Restore
1. Go to **Admin → Backups**
2. Find the media backup you want to restore
3. Click the restore icon
4. Confirm the restore action
5. Media files will be restored to the public storage disk

#### Website Restore
1. Go to **Admin → Backups**
2. Find the website export you want to restore
3. Click the restore icon
4. Choose to create a new website or restore to existing
5. Confirm the restore action
6. Website will be restored with all data and media

## Backup Storage

- **Location**: `storage/app/backups/`
- **Naming Convention**: 
  - Database: `database_{connection}_{date}_{time}.sql`
  - Media: `media_{disk}_{date}_{time}.zip`
  - Website: `website_{id}_{slug}_{date}_{time}.zip`

## Scheduled Backups

Backups are automatically created via Laravel's task scheduler:

```php
// Daily database backup at 2:00 AM UTC
Schedule::command('backup:create database')
    ->daily()
    ->at('02:00')
    ->timezone('UTC');

// Weekly media backup on Sundays at 3:00 AM UTC
Schedule::command('backup:create media')
    ->weekly()
    ->sundays()
    ->at('03:00')
    ->timezone('UTC');
```

**Important**: Ensure your cron is configured to run Laravel's scheduler:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Backup Management

### Viewing Backups
- All backups are listed in **Admin → Backups**
- Filter by type (database, media, website)
- Filter by status (completed, pending, failed)
- View backup details (size, creation date, creator)

### Deleting Backups
1. Go to **Admin → Backups**
2. Click the delete icon on any backup
3. Confirm deletion
4. Backup file and database record will be removed

### Automatic Cleanup
- Old backups are automatically deleted
- Keeps last 10 backups of each type
- Runs automatically after creating new backups

## Requirements

### Database Backups
- **MySQL/MariaDB**: Requires `mysqldump` command-line tool
- **SQLite**: Uses file copy (no additional tools needed)

### Media Backups
- **PHP ZipArchive**: Required for creating ZIP archives
- Usually included with PHP by default

### Storage
- Ensure `storage/app/backups/` directory is writable
- Monitor disk space for backup storage
- Consider moving backups to external storage for production

## Security Considerations

1. **Backup Files**: Store backups in a secure location
2. **Access Control**: Only admins can access backup management
3. **Restore Confirmation**: Always requires explicit confirmation
4. **File Permissions**: Backup files should have restricted permissions
5. **Offsite Backups**: Consider copying backups to external storage

## Best Practices

1. **Regular Backups**: Rely on scheduled backups for routine protection
2. **Manual Backups**: Create manual backups before major changes
3. **Test Restores**: Periodically test restore functionality
4. **Monitor Storage**: Keep an eye on backup storage usage
5. **Offsite Storage**: Copy important backups to external storage
6. **Documentation**: Document restore procedures for your team

## Troubleshooting

### Backup Fails
- Check file permissions on backup directory
- Verify database credentials (for database backups)
- Check available disk space
- Review Laravel logs for error messages

### Restore Fails
- Ensure backup file exists and is not corrupted
- Verify database connection (for database restores)
- Check available disk space
- Review Laravel logs for error messages

### Missing mysqldump
- Install MySQL client tools
- Ensure mysqldump is in system PATH
- For Linux: `sudo apt-get install mysql-client`
- For macOS: `brew install mysql-client`

## API Reference

### Services

#### BackupService
```php
$service = new \App\Services\BackupService();
$backup = $service->createDatabaseBackup();
$service->restoreDatabase($backup);
$service->cleanupOldBackups('database', 10);
```

#### MediaBackupService
```php
$service = new \App\Services\MediaBackupService();
$backup = $service->createMediaBackup('public');
$service->restoreMedia($backup, 'public');
```

#### WebsiteExportService
```php
$service = new \App\Services\WebsiteExportService();
$backup = $service->exportWebsite($website);
```

#### RestoreService
```php
$service = new \App\Services\RestoreService();
$service->restore($backup, ['create_new' => true]);
```
