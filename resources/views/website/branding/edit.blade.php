@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Branding - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back</a>
            <h1 class="text-3xl font-bold text-gray-900">Website Branding</h1>
            <p class="text-gray-600 mt-1">Manage logo and favicon for {{ $website->name }}</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.branding.update', $website) : route('websites.branding.update', $website) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6 space-y-6">
            @csrf
            @method('PUT')

            @php
                $generalSettings = $website->settings->general_settings ?? [];
                $logoText = $generalSettings['logo_text'] ?? $website->name ?? 'Website';
                $logoImage = $generalSettings['logo_image'] ?? null;
                $favicon = $generalSettings['favicon'] ?? null;
            @endphp

            <!-- Logo Text -->
            <div>
                <label for="logo_text" class="block text-base font-medium text-gray-700 mb-2">Logo Text</label>
                <input type="text" name="logo_text" id="logo_text" value="{{ old('logo_text', $logoText) }}" 
                    class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Enter logo text">
                <p class="mt-1 text-sm text-gray-500">Text displayed if no logo image is uploaded</p>
            </div>

            <!-- Logo Image -->
            <div>
                <label for="logo_image" class="block text-base font-medium text-gray-700 mb-2">Logo Image</label>
                @if($logoImage)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $logoImage) }}" alt="Logo" class="h-16 w-auto object-contain rounded-lg border border-gray-200">
                    </div>
                @endif
                <input type="file" name="logo_image" id="logo_image" accept="image/*" 
                    class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                <p class="mt-2 text-sm text-gray-500">Recommended size: 200x50px. Leave empty to keep current logo.</p>
                @error('logo_image')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Favicon -->
            <div>
                <label for="favicon" class="block text-base font-medium text-gray-700 mb-2">Favicon (Site Icon)</label>
                @if($favicon)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $favicon) }}" alt="Favicon" class="h-16 w-16 object-contain rounded-lg border border-gray-200">
                    </div>
                @endif
                <input type="file" name="favicon" id="favicon" accept="image/*" 
                    class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                <p class="mt-2 text-sm text-gray-500">Recommended size: 32x32px or 64x64px. This appears in browser tabs.</p>
                @error('favicon')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                    Save Branding
                </button>
            </div>
        </form>
</div>
@endsection
