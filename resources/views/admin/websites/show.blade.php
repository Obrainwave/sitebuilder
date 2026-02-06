@extends('layouts.admin')

@section('title', 'Website: ' . $website->name)

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $website->name }}</h1>
        <div class="flex space-x-2">
            <form action="{{ route('admin.backups.export-website', $website) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded">
                    Export Website
                </button>
            </form>
            <a href="{{ route('admin.websites.edit', $website) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-6 rounded">
                Edit
            </a>
            <a href="{{ route('admin.websites.access', $website) }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded">
                Access Restrictions
            </a>
            <a href="{{ route('admin.websites.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                Back to List
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Website Information</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="text-sm text-gray-900">{{ $website->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Subdomain</dt>
                <dd class="text-sm text-gray-900">{{ $website->subdomain }}.yourdomain.com</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                <dd class="text-sm text-gray-900">{{ $website->user->name }} ({{ $website->user->email }})</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Theme</dt>
                <dd class="text-sm text-gray-900">{{ $website->theme->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Expiry Date</dt>
                <dd class="text-sm text-gray-900">
                    {{ $website->expiry_date ? $website->expiry_date->format('M d, Y') : 'No expiry' }}
                    @if($website->expiry_date && $website->expiry_date->isPast())
                        <span class="ml-2 text-red-600">(Expired)</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="text-sm text-gray-900">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $website->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $website->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                <dd class="text-sm text-gray-900">{{ $website->created_at->format('M d, Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                <dd class="text-sm text-gray-900">{{ $website->updated_at->format('M d, Y') }}</dd>
            </div>
        </dl>
    </div>

    <!-- Website Management Actions -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Manage Website</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-4">
            <a href="{{ route('admin.websites.branding.edit', $website) }}" 
               class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div class="text-sm">Branding</div>
            </a>
            
            <a href="{{ route('admin.websites.theme-settings.edit', $website) }}" 
               class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                <div class="text-sm">Theme</div>
            </a>
            
            <a href="{{ route('admin.websites.pages.index', $website) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div class="text-sm">Pages</div>
            </a>
            
            <a href="{{ route('admin.websites.navigation.index', $website) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <div class="text-sm">Navigation</div>
            </a>
            
            <a href="{{ route('admin.websites.forms.index', $website) }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div class="text-sm">Forms</div>
            </a>
            
            <a href="{{ route('admin.websites.analytics.index', $website) }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <div class="text-sm">Analytics</div>
            </a>
            
            <a href="{{ route('admin.websites.access', $website) }}" 
               class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
                <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <div class="text-sm">Access</div>
            </a>
        </div>
    </div>

    @if($website->settings)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Website Settings</h3>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Language</dt>
                    <dd class="text-sm text-gray-900">{{ $website->settings->language }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Timezone</dt>
                    <dd class="text-sm text-gray-900">{{ $website->settings->timezone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Maintenance Mode</dt>
                    <dd class="text-sm text-gray-900">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $website->settings->maintenance_mode ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $website->settings->maintenance_mode ? 'Enabled' : 'Disabled' }}
                        </span>
                    </dd>
                </div>
                @if($website->settings->maintenance_password)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Password Protected</dt>
                    <dd class="text-sm text-gray-900">Yes</dd>
                </div>
                @endif
                @if($website->settings->ip_whitelist && count($website->settings->ip_whitelist) > 0)
                <div>
                    <dt class="text-sm font-medium text-gray-500">IP Whitelist</dt>
                    <dd class="text-sm text-gray-900">{{ count($website->settings->ip_whitelist) }} IP(s) whitelisted</dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Homepage</dt>
                    <dd class="text-sm text-gray-900">{{ $website->settings->homepage_slug ?? 'Not set' }}</dd>
                </div>
            </dl>
        </div>
    @endif

    @if($website->is_expired || ($website->expiry_date && $website->expiry_date->isPast()))
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reactivate Expired Website</h3>
            <form action="{{ route('admin.websites.reactivate', $website) }}" method="POST">
                @csrf
                <div class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label for="reactivate_expiry_date" class="block text-base font-medium text-gray-700 mb-2">New Expiry Date (Optional)</label>
                        <input type="date" name="expiry_date" id="reactivate_expiry_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="mt-1 text-sm text-gray-500">Leave blank for no expiry</p>
                    </div>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded">
                        Reactivate
                    </button>
                </div>
            </form>
        </div>
    @endif

    @if($website->expiry_date && !$website->is_expired)
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Extend Expiry Date</h3>
            <form action="{{ route('admin.websites.extend-expiry', $website) }}" method="POST">
                @csrf
                <div class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label for="expiry_date" class="block text-base font-medium text-gray-700 mb-2">New Expiry Date</label>
                        <input type="date" name="expiry_date" id="expiry_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                        Extend
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
