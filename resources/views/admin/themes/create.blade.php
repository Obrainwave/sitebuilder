@extends('layouts.admin')

@section('title', 'Create Theme')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create New Theme</h1>

    <form action="{{ route('admin.themes.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6">
        @csrf

        <div class="mb-6">
            <label for="name" class="block text-base font-medium text-gray-700 mb-2">Theme Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="category_slug" class="block text-base font-medium text-gray-700 mb-2">Category</label>
            <select name="category_slug" id="category_slug" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select a category</option>
                <option value="business" {{ old('category_slug') == 'business' ? 'selected' : '' }}>Business</option>
                <option value="bank" {{ old('category_slug') == 'bank' ? 'selected' : '' }}>Bank</option>
                <option value="ecommerce" {{ old('category_slug') == 'ecommerce' ? 'selected' : '' }}>Ecommerce</option>
                <option value="blog" {{ old('category_slug') == 'blog' ? 'selected' : '' }}>Blog</option>
                <option value="celebrity" {{ old('category_slug') == 'celebrity' ? 'selected' : '' }}>Celebrity</option>
            </select>
            <p class="mt-2 text-sm text-gray-500">This will be used in the theme folder structure: themes/{category_slug}/{theme_slug}/</p>
            @error('category_slug')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="description" class="block text-base font-medium text-gray-700 mb-2">Description</label>
            <textarea name="description" id="description" rows="4" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="preview_image" class="block text-base font-medium text-gray-700 mb-2">Preview Image</label>
            <input type="file" name="preview_image" id="preview_image" accept="image/*" class="block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-base file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
            @error('preview_image')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.themes.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Create Theme
            </button>
        </div>
    </form>
</div>
@endsection
