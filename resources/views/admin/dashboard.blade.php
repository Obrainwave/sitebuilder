@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header-title', 'Overview')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Websites Card -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Websites</p>
                    <p class="text-xs text-gray-500 mt-1">All time</p>
                </div>
                <div class="bg-blue-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_websites']) }}</p>
                <p class="text-sm text-gray-600 mt-2">Active: {{ $stats['active_websites'] }}</p>
            </div>
            <!-- Simple Chart Placeholder -->
            <div class="mt-4 h-16 bg-gradient-to-r from-blue-400 to-blue-600 rounded opacity-20"></div>
        </div>

        <!-- Total Users Card -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-xs text-gray-500 mt-1">Registered users</p>
                </div>
                <div class="bg-purple-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                <p class="text-sm text-gray-600 mt-2">Active accounts</p>
            </div>
            <!-- Simple Chart Placeholder -->
            <div class="mt-4 h-16 bg-gradient-to-r from-purple-400 to-purple-600 rounded opacity-20"></div>
        </div>

        <!-- Total Themes Card -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Themes</p>
                    <p class="text-xs text-gray-500 mt-1">Available themes</p>
                </div>
                <div class="bg-green-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_themes']) }}</p>
                <p class="text-sm text-gray-600 mt-2">Theme library</p>
            </div>
            <!-- Simple Chart Placeholder -->
            <div class="mt-4 h-16 bg-gradient-to-r from-green-400 to-green-600 rounded opacity-20"></div>
        </div>
    </div>

    <!-- Active Websites Section -->
    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4 text-center">ACTIVE WEBSITES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($recent_websites->take(4) as $website)
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <!-- Image Placeholder -->
                    <div class="h-48 bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 relative">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                        </div>
                    </div>
                    <!-- Content -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $website->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $website->theme->name }} | Last Update: {{ $website->updated_at->format('d M Y') }}</p>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs font-medium text-gray-500">{{ $website->subdomain }}.yourdomain.com</span>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $website->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $website->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 bg-white rounded-lg shadow-sm p-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                    <p class="text-gray-500">No websites yet</p>
                    <a href="{{ route('admin.websites.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">Create your first website</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Themes Section -->
    @if($recent_themes->count() > 0)
    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Themes</h2>
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recent_themes->take(5) as $theme)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $theme->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $theme->category_slug }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $theme->creator->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $theme->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $theme->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
