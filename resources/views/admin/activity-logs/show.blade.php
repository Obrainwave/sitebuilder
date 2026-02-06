@extends('layouts.admin')

@section('title', 'Activity Log Details')

@section('content')
<div>
    <div class="mb-6">
        <a href="{{ route('admin.activity-logs.index') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Activity Logs</a>
        <h1 class="text-3xl font-bold text-gray-900">Activity Log Details</h1>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Log Information</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Date/Time</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->created_at->format('M d, Y H:i:s') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">User</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->user ? $activityLog->user->name : 'System' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Action</dt>
                <dd class="text-sm text-gray-900">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $activityLog->action === 'created' ? 'bg-green-100 text-green-800' : 
                           ($activityLog->action === 'updated' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($activityLog->action) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Model Type</dt>
                <dd class="text-sm text-gray-900">{{ class_basename($activityLog->model_type) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Model ID</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->model_id ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Website</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->website ? $activityLog->website->name : '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->ip_address ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">User Agent</dt>
                <dd class="text-sm text-gray-900">{{ $activityLog->user_agent ?? '-' }}</dd>
            </div>
        </dl>
    </div>

    @if($activityLog->old_values || $activityLog->new_values)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($activityLog->old_values)
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Old Values</h3>
                    <pre class="bg-gray-50 p-4 rounded text-sm overflow-x-auto">{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
            @if($activityLog->new_values)
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">New Values</h3>
                    <pre class="bg-gray-50 p-4 rounded text-sm overflow-x-auto">{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
