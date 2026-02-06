@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'SEO Settings - ' . $page->title)

@section('content')
    <div>
            <div class="mb-6">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}"
                    class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Pages</a>
                <h1 class="text-3xl font-bold text-gray-900">SEO Settings: {{ $page->title }}</h1>
                <p class="text-gray-600 mt-1">Optimize this page for search engines</p>
            </div>

            <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.seo.update', [$website, $page]) : route('website.seo.update', [$website, $page]) }}" method="POST" enctype="multipart/form-data"
                class="bg-white shadow rounded-lg p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Meta Title -->
                <div>
                    <label for="meta_title" class="block text-base font-medium text-gray-700 mb-2">
                        Meta Title
                        <span class="text-sm text-gray-500 font-normal">(Recommended: 50-60 characters)</span>
                    </label>
                    <input type="text" name="meta_title" id="meta_title"
                        value="{{ old('meta_title', $seoMetadata->meta_title) }}" maxlength="255"
                        class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="{{ $page->title }}">
                    <p class="mt-1 text-sm text-gray-500">
                        <span id="title-length">0</span>/255 characters
                    </p>
                    @error('meta_title')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Meta Description -->
                <div>
                    <label for="meta_description" class="block text-base font-medium text-gray-700 mb-2">
                        Meta Description
                        <span class="text-sm text-gray-500 font-normal">(Recommended: 150-160 characters)</span>
                    </label>
                    <textarea name="meta_description" id="meta_description" rows="3" maxlength="500"
                        class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="A brief description of this page for search engines">{{ old('meta_description', $seoMetadata->meta_description) }}</textarea>
                    <p class="mt-1 text-sm text-gray-500">
                        <span id="description-length">0</span>/500 characters
                    </p>
                    @error('meta_description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keywords -->
                <div>
                    <label for="keywords" class="block text-base font-medium text-gray-700 mb-2">
                        Keywords
                        <span class="text-sm text-gray-500 font-normal">(Comma-separated)</span>
                    </label>
                    <input type="text" name="keywords" id="keywords"
                        value="{{ old('keywords', $seoMetadata->keywords) }}" maxlength="500"
                        class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="keyword1, keyword2, keyword3">
                    <p class="mt-1 text-sm text-gray-500">Separate keywords with commas</p>
                    @error('keywords')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Canonical URL -->
                <div>
                    <label for="canonical_url" class="block text-base font-medium text-gray-700 mb-2">Canonical URL</label>
                    <input type="url" name="canonical_url" id="canonical_url"
                        value="{{ old('canonical_url', $seoMetadata->canonical_url) }}" maxlength="500"
                        class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="https://example.com/page">
                    <p class="mt-1 text-sm text-gray-500">The canonical URL for this page (optional)</p>
                    @error('canonical_url')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Open Graph Image -->
                <div>
                    <label for="og_image" class="block text-base font-medium text-gray-700 mb-2">Open Graph Image</label>
                    @if ($seoMetadata->og_image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $seoMetadata->og_image) }}" alt="OG Image"
                                class="h-32 w-auto rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="og_image" id="og_image" accept="image/*"
                        class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-sm text-gray-500">Recommended size: 1200x630px. Used for social media previews.</p>
                    @error('og_image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Indexable Toggle -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="indexable" value="1"
                            {{ old('indexable', $seoMetadata->indexable ?? true) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <span class="ml-2 text-base text-gray-700">Allow search engines to index this page</span>
                    </label>
                    <p class="mt-1 text-sm text-gray-500 ml-6">Uncheck to add "noindex" meta tag</p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                        Save SEO Settings
                    </button>
                </div>
            </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('meta_title');
            const descriptionInput = document.getElementById('meta_description');
            const titleLength = document.getElementById('title-length');
            const descriptionLength = document.getElementById('description-length');

            function updateLength(input, lengthElement) {
                lengthElement.textContent = input.value.length;
            }

            titleInput.addEventListener('input', () => updateLength(titleInput, titleLength));
            descriptionInput.addEventListener('input', () => updateLength(descriptionInput, descriptionLength));

            // Initialize lengths
            updateLength(titleInput, titleLength);
            updateLength(descriptionInput, descriptionLength);
        });
    </script>
@endsection
