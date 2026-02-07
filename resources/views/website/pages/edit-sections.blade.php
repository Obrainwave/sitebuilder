@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Edit: ' . $page->title)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.index', $website) : route('website.pages.index', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Pages</a>
            <h1 class="text-3xl font-bold text-gray-900">Edit: {{ $page->title }}</h1>
            <p class="text-gray-600 mt-1">Edit all sections of this page</p>
        </div>

        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.pages.update', [$website, $page]) : route('website.pages.update', [$website, $page]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @foreach($sections as $sectionIndex => $section)
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $section['name'] }}</h2>
                        @if(isset($section['description']))
                            <p class="text-sm text-gray-600 mt-1">{{ $section['description'] }}</p>
                        @endif
                    </div>

                    <div class="space-y-4">
                        @foreach($section['fields'] as $field)
                            <div>
                                <label for="sections_{{ $field['key'] }}" class="block text-base font-medium text-gray-700 mb-2">
                                    {{ $field['label'] }}
                                    @if(isset($field['description']))
                                        <span class="text-sm font-normal text-gray-500">({{ $field['description'] }})</span>
                                    @endif
                                </label>

                                @if($field['type'] === 'image')
                                    @php
                                        $currentValue = $sectionValues[$field['key']] ?? $field['default'] ?? null;
                                        $isDefaultImage = $currentValue && !str_starts_with($currentValue, 'websites/') && !str_starts_with($currentValue, 'storage/');
                                    @endphp
                                    
                                    @if($currentValue && !$isDefaultImage)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $currentValue) }}" alt="{{ $field['label'] }}" class="h-48 w-auto object-contain rounded-lg border border-gray-200">
                                        </div>
                                    @elseif($isDefaultImage)
                                        <div class="mb-3">
                                            <img src="{{ asset($currentValue) }}" alt="{{ $field['label'] }}" class="h-48 w-auto object-contain rounded-lg border border-gray-200">
                                        </div>
                                    @endif
                                    
                                    <input type="file" 
                                           name="sections[{{ $field['key'] }}]" 
                                           id="sections_{{ $field['key'] }}" 
                                           accept="image/*" 
                                           class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    @if($currentValue)
                                        <input type="hidden" name="sections_current[{{ $field['key'] }}]" value="{{ $currentValue }}">
                                        <p class="mt-2 text-sm text-gray-500">Leave empty to keep current image</p>
                                    @endif
                                    
                                    
                                @elseif($field['type'] === 'media')
                                    @php
                                        $currentValue = $sectionValues[$field['key']] ?? $field['default'] ?? null;
                                        $isDefaultMedia = $currentValue && !str_starts_with($currentValue, 'websites/') && !str_starts_with($currentValue, 'storage/');
                                        $isVideo = $currentValue && (str_ends_with($currentValue, '.mp4') || str_ends_with($currentValue, '.webm') || str_ends_with($currentValue, '.ogg'));
                                    @endphp
                                    
                                    @if($currentValue)
                                        <div class="mb-3">
                                            @if($isVideo)
                                                <video src="{{ $isDefaultMedia ? asset($currentValue) : asset('storage/' . $currentValue) }}" controls class="h-48 w-auto rounded-lg border border-gray-200"></video>
                                            @else
                                                <img src="{{ $isDefaultMedia ? asset($currentValue) : asset('storage/' . $currentValue) }}" alt="{{ $field['label'] }}" class="h-48 w-auto object-contain rounded-lg border border-gray-200">
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <input type="file" 
                                           name="sections[{{ $field['key'] }}]" 
                                           id="sections_{{ $field['key'] }}" 
                                           accept="image/*,video/*" 
                                           class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    @if($currentValue)
                                        <input type="hidden" name="sections_current[{{ $field['key'] }}]" value="{{ $currentValue }}">
                                        <p class="mt-2 text-sm text-gray-500">Leave empty to keep current media</p>
                                    @endif

                                @elseif($field['type'] === 'color')
                                    <div class="flex items-center space-x-3">
                                        <input type="color" 
                                               name="sections[{{ $field['key'] }}]" 
                                               id="sections_{{ $field['key'] }}" 
                                               value="{{ old("sections.{$field['key']}", $sectionValues[$field['key']] ?? $field['default'] ?? '#000000') }}" 
                                               class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                                        <input type="text" 
                                               name="sections[{{ $field['key'] }}]" 
                                               value="{{ old("sections.{$field['key']}", $sectionValues[$field['key']] ?? $field['default'] ?? '#000000') }}" 
                                               class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                               pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$"
                                               placeholder="#000000">
                                    </div>
                                    
                                @elseif($field['type'] === 'textarea')
                                    <textarea name="sections[{{ $field['key'] }}]" 
                                              id="sections_{{ $field['key'] }}" 
                                              rows="{{ $field['rows'] ?? 3 }}" 
                                              class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="{{ $field['placeholder'] ?? '' }}">{{ old("sections.{$field['key']}", $sectionValues[$field['key']] ?? $field['default'] ?? '') }}</textarea>
                                    <p class="mt-1 text-xs text-gray-500">You can use HTML tags: &lt;br&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;u&gt;, &lt;p&gt;, &lt;span&gt;, &lt;a&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;h1&gt;-&lt;h6&gt;</p>
                                    
                                @else
                                    <input type="{{ $field['type'] }}" 
                                           name="sections[{{ $field['key'] }}]" 
                                           id="sections_{{ $field['key'] }}" 
                                           value="{{ old("sections.{$field['key']}", $sectionValues[$field['key']] ?? $field['default'] ?? '') }}" 
                                           class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="{{ $field['placeholder'] ?? '' }}">
                                    @if($field['type'] === 'text')
                                        <p class="mt-1 text-xs text-gray-500">You can use HTML tags: &lt;br&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;u&gt;, &lt;span&gt;</p>
                                    @endif
                                @endif
                                
                                @error("sections.{$field['key']}")
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Publish Toggle -->
            <div class="bg-white shadow rounded-lg p-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $pageContent->is_published) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Publish this page</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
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
    // Sync color picker with text input
    document.querySelectorAll('input[type="color"]').forEach(function(colorInput) {
        const textInput = colorInput.nextElementSibling;
        if (textInput && textInput.tagName === 'INPUT') {
            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });
            textInput.addEventListener('input', function() {
                if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        }
    });
});
</script>
@endsection
