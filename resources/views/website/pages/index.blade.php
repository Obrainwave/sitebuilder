@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Pages - ' . $website->name)

@section('content')
    <div>
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $website->name }}</h1>
                    <p class="text-gray-600">Manage your website pages and content</p>
                </div>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.navigation.index', $website) : route('website.navigation.index', $website) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    Manage Navigation
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pagesWithContent as $item)
                    @php
                        $page = $item['page'];
                        $content = $item['content'];
                    @endphp
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $page->title }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $page->slug }}</p>
                                </div>
                                @if ($content && $content->is_published)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Published
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Draft
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between mt-4">
                                <span class="text-xs text-gray-500">
                                    @if ($content)
                                        Last updated: {{ $content->updated_at->format('M d, Y') }}
                                    @else
                                        Not edited yet
                                    @endif
                                </span>
                                <div class="flex space-x-2">
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.edit', [$website, $page]) : route('website.pages.edit', [$website, $page]) }}"
                                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Edit
                                    </a>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.seo.edit', [$website, $page]) : route('website.seo.edit', [$website, $page]) }}"
                                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        SEO
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white rounded-lg shadow-sm p-12 text-center">
                        <p class="text-gray-500">No pages available for this theme.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
