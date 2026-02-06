@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Analytics - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back {{ auth()->user()->isAdmin() ? 'to Website' : 'to Dashboard' }}</a>
            <h1 class="text-3xl font-bold text-gray-900">Analytics: {{ $website->name }}</h1>
            <p class="text-gray-600 mt-1">Track your website performance and visitor behavior</p>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="{{ auth()->user()->isAdmin() ? route('admin.websites.analytics.index', $website) : route('website.analytics.index', $website) }}" class="flex items-end space-x-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">
                    Filter
                </button>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Page Views</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalViews) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Unique Visitors</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($uniqueVisitors) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Top Pages</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $topPages->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Form Submissions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($formSubmissions->sum('submissions_count')) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Top Pages -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Top Pages</h2>
                @if($topPages->count() > 0)
                    <div class="space-y-3">
                        @foreach($topPages as $page)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-base font-medium text-gray-900">{{ $page->page_slug ?: 'Unknown' }}</p>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="text-base text-gray-600">{{ number_format($page->views) }} views</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No page views recorded yet.</p>
                @endif
            </div>

            <!-- Traffic Sources -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Traffic Sources</h2>
                @if($trafficSources->count() > 0)
                    <div class="space-y-3">
                        @foreach($trafficSources as $source)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-base font-medium text-gray-900">{{ $source->source }}</p>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="text-base text-gray-600">{{ number_format($source->visits) }} visits</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No traffic data available.</p>
                @endif
            </div>
        </div>

        <!-- Daily Views Chart -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Daily Page Views</h2>
            @if($dailyViews->count() > 0)
                <div class="h-64 flex items-end space-x-1">
                    @php
                        $maxViews = $dailyViews->max('views') ?: 1;
                    @endphp
                    @foreach($dailyViews as $day)
                        <div class="flex-1 flex flex-col items-center">
                            <div 
                                class="w-full bg-indigo-600 rounded-t hover:bg-indigo-700 transition-colors" 
                                style="height: {{ ($day->views / $maxViews) * 100 }}%"
                                title="{{ $day->date }}: {{ $day->views }} views"
                            ></div>
                            <span class="text-xs text-gray-500 mt-1 transform -rotate-45 origin-top-left">{{ \Carbon\Carbon::parse($day->date)->format('M d') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No data available for the selected date range.</p>
            @endif
        </div>

        <!-- Form Conversion Rates -->
        @if($formSubmissions->count() > 0)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Form Conversion Rates</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Form Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submissions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($formSubmissions as $form)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $form->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($form->submissions_count) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- UTM Sources -->
        @if($utmSources->count() > 0)
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">UTM Campaign Sources</h2>
            <div class="space-y-3">
                @foreach($utmSources as $utm)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base font-medium text-gray-900">{{ $utm->utm_source }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-base text-gray-600">{{ number_format($utm->visits) }} visits</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
</div>
@endsection
