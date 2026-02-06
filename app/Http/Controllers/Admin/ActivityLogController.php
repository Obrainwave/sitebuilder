<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Website;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of activity logs.
     */
    public function index(Request $request)
    {
        $query = AuditLog::with(['user', 'website'])
            ->latest();

        // Filter by website
        if ($request->filled('website_id')) {
            $query->where('website_id', $request->website_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->paginate(50);
        $websites = Website::orderBy('name')->get();

        return view('admin.activity-logs.index', compact('logs', 'websites'));
    }

    /**
     * Display the specified activity log.
     */
    public function show(AuditLog $activityLog)
    {
        $activityLog->load(['user', 'website']);
        return view('admin.activity-logs.show', compact('activityLog'));
    }
}
