@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Edit: ' . $page->title)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Pages</a>
            <h1 class="text-3xl font-bold text-gray-900">Edit: {{ $page->title }}</h1>
        </div>

        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.update', [$website, $page]) : route('website.pages.update', [$website, $page]) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Banner Section -->
            <div>
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Banner</h2>
                
                <div class="mb-4">
                    <label for="banner_image" class="block text-base font-medium text-gray-700 mb-2">Banner Image</label>
                    @if($pageContent->banner_image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $pageContent->banner_image) }}" alt="Banner" class="h-48 w-full object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="banner_image" id="banner_image" accept="image/*" class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                    @error('banner_image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="banner_text" class="block text-base font-medium text-gray-700 mb-2">Banner Text</label>
                    <textarea name="banner_text" id="banner_text" rows="3" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('banner_text', $pageContent->banner_text) }}</textarea>
                    @error('banner_text')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Content Blocks Section -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-900">Content Blocks</h2>
                    <button type="button" id="add-block" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded text-base">
                        + Add Block
                    </button>
                </div>

                <div id="content-blocks-container" class="space-y-4">
                    @if($pageContent->content_blocks && count($pageContent->content_blocks) > 0)
                        @foreach($pageContent->content_blocks as $index => $block)
                            <div class="border border-gray-300 rounded-lg p-4 block-item" data-index="{{ $index }}">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm font-medium text-gray-700">Block {{ $index + 1 }}</span>
                                    <button type="button" class="remove-block text-red-600 hover:text-red-800 text-sm">Remove</button>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Block Type</label>
                                    <select name="content_blocks[{{ $index }}][type]" class="block-type block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="text" {{ $block['type'] == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="html" {{ $block['type'] == 'html' ? 'selected' : '' }}>HTML</option>
                                        <option value="image" {{ $block['type'] == 'image' ? 'selected' : '' }}>Image</option>
                                    </select>
                                </div>

                                <div class="block-content">
                                    @if($block['type'] === 'image')
                                        @if($block['content'])
                                            <div class="mb-3">
                                                <img src="{{ asset('storage/' . $block['content']) }}" alt="Content" class="h-32 rounded-lg">
                                                <input type="hidden" name="content_blocks[{{ $index }}][content]" value="{{ $block['content'] }}">
                                            </div>
                                        @endif
                                        <input type="file" name="content_blocks[{{ $index }}][image_file]" accept="image/*" class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        <p class="mt-2 text-sm text-gray-500">Leave empty to keep current image</p>
                                    @else
                                        <textarea name="content_blocks[{{ $index }}][content]" rows="4" class="block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $block['content'] }}</textarea>
                                    @endif
                                </div>

                                <input type="hidden" name="content_blocks[{{ $index }}][order]" value="{{ $block['order'] ?? $index }}" class="block-order">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Publish Toggle -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $pageContent->is_published) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Publish this page</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let blockIndex = {{ $pageContent->content_blocks ? count($pageContent->content_blocks) : 0 }};
    
    // Add new block
    document.getElementById('add-block')?.addEventListener('click', function() {
        const container = document.getElementById('content-blocks-container');
        const blockHtml = `
            <div class="border border-gray-300 rounded-lg p-4 block-item" data-index="${blockIndex}">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-medium text-gray-700">Block ${blockIndex + 1}</span>
                    <button type="button" class="remove-block text-red-600 hover:text-red-800 text-sm">Remove</button>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Block Type</label>
                    <select name="content_blocks[${blockIndex}][type]" class="block-type block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="text">Text</option>
                        <option value="html">HTML</option>
                        <option value="image">Image</option>
                    </select>
                </div>
                <div class="block-content">
                    <textarea name="content_blocks[${blockIndex}][content]" rows="4" class="block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <input type="hidden" name="content_blocks[${blockIndex}][order]" value="${blockIndex}" class="block-order">
            </div>
        `;
        container.insertAdjacentHTML('beforeend', blockHtml);
        blockIndex++;
    });

    // Remove block
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-block')) {
            e.target.closest('.block-item').remove();
        }
    });

    // Change block type
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('block-type')) {
            const blockItem = e.target.closest('.block-item');
            const contentDiv = blockItem.querySelector('.block-content');
            const blockType = e.target.value;
            const index = blockItem.dataset.index;
            
            // Check if there's an existing hidden input with image path
            const existingImage = contentDiv.querySelector('input[type="hidden"]');
            const existingImagePath = existingImage ? existingImage.value : '';

            if (blockType === 'image') {
                let html = '';
                if (existingImagePath) {
                    html += `<div class="mb-3">
                        <img src="/storage/${existingImagePath}" alt="Content" class="h-32 rounded-lg">
                        <input type="hidden" name="content_blocks[${index}][content]" value="${existingImagePath}">
                    </div>`;
                }
                html += `<input type="file" name="content_blocks[${index}][image_file]" accept="image/*" class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-2 text-sm text-gray-500">Leave empty to keep current image</p>`;
                contentDiv.innerHTML = html;
            } else {
                const existingContent = contentDiv.querySelector('textarea') ? contentDiv.querySelector('textarea').value : '';
                contentDiv.innerHTML = `
                    <textarea name="content_blocks[${index}][content]" rows="4" class="block w-full px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">${existingContent}</textarea>
                `;
            }
        }
    });
});
</script>
@endsection
