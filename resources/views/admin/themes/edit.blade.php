@extends('layouts.admin')

@section('title', 'Edit Theme')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Theme: {{ $theme->name }}</h1>

    <form action="{{ route('admin.themes.update', $theme) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="name" class="block text-base font-medium text-gray-700 mb-2">Theme Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $theme->name) }}" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="category_slug" class="block text-base font-medium text-gray-700 mb-2">Category</label>
            <select name="category_slug" id="category_slug" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select a category</option>
                <option value="business" {{ old('category_slug', $theme->category_slug) == 'business' ? 'selected' : '' }}>Business</option>
                <option value="bank" {{ old('category_slug', $theme->category_slug) == 'bank' ? 'selected' : '' }}>Bank</option>
                <option value="ecommerce" {{ old('category_slug', $theme->category_slug) == 'ecommerce' ? 'selected' : '' }}>Ecommerce</option>
                <option value="blog" {{ old('category_slug', $theme->category_slug) == 'blog' ? 'selected' : '' }}>Blog</option>
                <option value="celebrity" {{ old('category_slug', $theme->category_slug) == 'celebrity' ? 'selected' : '' }}>Celebrity</option>
            </select>
            @error('category_slug')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="description" class="block text-base font-medium text-gray-700 mb-2">Description</label>
            <textarea name="description" id="description" rows="4" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $theme->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="preview_image" class="block text-base font-medium text-gray-700 mb-2">Preview Image</label>
            @if($theme->preview_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $theme->preview_image) }}" alt="Preview" class="h-40 w-auto rounded-lg">
                </div>
            @endif
            <input type="file" name="preview_image" id="preview_image" accept="image/*" class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
            @error('preview_image')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $theme->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <span class="ml-2 text-sm text-gray-700">Active</span>
            </label>
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.themes.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Update Theme
            </button>
        </div>
    </form>
</div>
@endsection
