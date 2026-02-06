@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Navigation - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Pages</a>
            <h1 class="text-3xl font-bold text-gray-900">Navigation Management</h1>
            <p class="text-gray-600 mt-1">Arrange page order and set homepage for {{ $website->name }}</p>
        </div>

        <!-- Homepage Selection -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Homepage</h2>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.navigation.set-homepage', $website) : route('website.navigation.set-homepage', $website) }}" method="POST">
                @csrf
                <div class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label for="homepage_slug" class="block text-base font-medium text-gray-700 mb-2">Select Homepage</label>
                        <select name="homepage_slug" id="homepage_slug" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a page</option>
                            @foreach($pages as $page)
                                <option value="{{ $page->slug }}" {{ $settings && $settings->homepage_slug == $page->slug ? 'selected' : '' }}>
                                    {{ $page->title }} ({{ $page->slug }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                        Set Homepage
                    </button>
                </div>
            </form>
        </div>

        <!-- Navigation Order -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Menu Order</h2>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.navigation.update-order', $website) : route('website.navigation.update-order', $website) }}" method="POST" id="navigation-form">
                @csrf
                <div class="space-y-3" id="pages-list">
                    @foreach($pages as $index => $page)
                        <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-400 cursor-move" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900">{{ $page->title }}</h3>
                                <p class="text-sm text-gray-500">{{ $page->slug }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div>
                                    <label class="text-sm text-gray-700">Order:</label>
                                    <input type="number" name="pages[{{ $index }}][order]" value="{{ $page->default_order }}" min="0" class="w-24 px-3 py-2 text-base rounded-md border-gray-300">
                                </div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="pages[{{ $index }}][menu_visible]" value="1" {{ $page->menu_visible ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700">Show in menu</span>
                                </label>
                            </div>
                            <input type="hidden" name="pages[{{ $index }}][id]" value="{{ $page->id }}">
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                        Save Navigation
                    </button>
                </div>
            </form>
        </div>
</div>
@endsection
