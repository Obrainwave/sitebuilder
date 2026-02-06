<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Models\Website;
use App\Services\BackupService;
use App\Services\MediaBackupService;
use App\Services\RestoreService;
use App\Services\WebsiteExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    /**
     * Display a listing of backups.
     */
    public function index(Request $request)
    {
        $query = Backup::with(['website', 'creator'])->latest();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $backups = $query->paginate(20);
        $websites = Website::orderBy('name')->get();

        return view('admin.backups.index', compact('backups', 'websites'));
    }

    /**
     * Create a database backup.
     */
    public function createDatabaseBackup()
    {
        $backupService = new BackupService();
        $backup = $backupService->createDatabaseBackup();

        if ($backup && $backup->status === 'completed') {
            return redirect()->route('admin.backups.index')
                ->with('success', "Database backup created: {$backup->filename}");
        }

        return redirect()->route('admin.backups.index')
            ->with('error', 'Database backup failed.');
    }

    /**
     * Create a media backup.
     */
    public function createMediaBackup()
    {
        $mediaService = new MediaBackupService();
        $backup = $mediaService->createMediaBackup();

        if ($backup && $backup->status === 'completed') {
            return redirect()->route('admin.backups.index')
                ->with('success', "Media backup created: {$backup->filename}");
        }

        return redirect()->route('admin.backups.index')
            ->with('error', 'Media backup failed.');
    }

    /**
     * Export a website.
     */
    public function exportWebsite(Website $website)
    {
        $exportService = new WebsiteExportService();
        $backup = $exportService->exportWebsite($website);

        if ($backup && $backup->status === 'completed') {
            return redirect()->route('admin.backups.index')
                ->with('success', "Website export created: {$backup->filename}");
        }

        return redirect()->route('admin.backups.index')
            ->with('error', 'Website export failed.');
    }

    /**
     * Download a backup.
     */
    public function download(Backup $backup)
    {
        if (!$backup->fileExists()) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup file not found.');
        }

        return response()->download($backup->path, $backup->filename);
    }

    /**
     * Restore a backup.
     */
    public function restore(Request $request, Backup $backup)
    {
        $request->validate([
            'confirm' => 'required|accepted',
        ]);

        try {
            $restoreService = new RestoreService();
            $options = $request->only(['create_new', 'website_id', 'disk']);
            
            $restoreService->restore($backup, $options);

            return redirect()->route('admin.backups.index')
                ->with('success', 'Backup restored successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Delete a backup.
     */
    public function destroy(Backup $backup)
    {
        if ($backup->fileExists()) {
            @unlink($backup->path);
        }

        $backup->delete();

        return redirect()->route('admin.backups.index')
            ->with('success', 'Backup deleted successfully.');
    }
}
