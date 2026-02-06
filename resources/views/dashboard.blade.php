@extends('layouts.user')

@section('title', 'Dashboard')
@section('header-title', 'Overview')

@section('content')
<div>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <p class="text-sm text-blue-800">
                            You have <strong>{{ auth()->user()->unreadNotifications->count() }}</strong> unread notification(s).
                        </p>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        View All →
                    </a>
                </div>
            </div>
        @endif
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-gray-600">This is your user dashboard. You can manage your websites here.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse(auth()->user()->websites as $website)
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 relative">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $website->name }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $website->theme->name }} | {{ $website->subdomain }}.yourdomain.com</p>
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $website->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $website->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            @if($website->expiry_date)
                                <span class="text-xs text-gray-500">
                                    Expires: {{ $website->expiry_date->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-2">
                            <a href="{{ route('website.pages.index', $website) }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                Manage Pages
                            </a>
                            <a href="{{ route('website.forms.index', $website) }}" class="block w-full text-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                Manage Forms
                            </a>
                            <a href="{{ route('website.analytics.index', $website) }}" class="block w-full text-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                                View Analytics
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white rounded-lg shadow-sm p-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                    <p class="text-gray-500 mb-2">You don't have any websites yet.</p>
                    <p class="text-sm text-gray-400">Contact an administrator to get started.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
