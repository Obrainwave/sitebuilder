<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="antialiased bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Left Sidebar -->
        <aside class="fixed left-0 top-0 h-screen w-64 bg-gray-900 text-white overflow-y-auto">
            <div class="p-4">
                <!-- Dashboard Button -->
                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center space-x-3 bg-gray-800 hover:bg-gray-700 rounded-lg p-3 mb-6 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    <span class="font-semibold">Dashboard</span>
                </a>

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <!-- DASHBOARD Section -->
                    <div class="mb-6">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 px-3">DASHBOARD</p>
                        <a href="{{ route('user.dashboard') }}"
                            class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('user.dashboard') ? 'bg-gray-800' : 'hover:bg-gray-800' }} transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span>Overview</span>
                        </a>
                        <a href="{{ route('notifications.index') }}"
                            class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('notifications.*') ? 'bg-gray-800' : 'hover:bg-gray-800' }} transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            <span>Notifications</span>
                        </a>
                    </div>

                    <!-- WEBSITES Section -->
                    @if(auth()->user()->websites->count() > 0)
                    <div class="mb-6">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 px-3">MY WEBSITES</p>
                        @foreach(auth()->user()->websites->take(5) as $website)
                            @php
                                $isActive = request()->routeIs('website.*') && 
                                            request()->route('website') && 
                                            request()->route('website')->id == $website->id;
                            @endphp
                            <a href="{{ route('website.pages.index', $website) }}"
                                class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ $isActive ? 'bg-gray-800' : 'hover:bg-gray-800' }} transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                                    </path>
                                </svg>
                                <span class="truncate">{{ $website->name }}</span>
                            </a>
                        @endforeach
                    </div>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col ml-64">
            <!-- Top Header -->
            <header class="sticky top-0 z-10 bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-lg font-semibold text-gray-800">@yield('header-title', 'Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        @include('components.notifications-dropdown')
                        <!-- User Profile -->
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff"
                                    alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full">
                                <span class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
