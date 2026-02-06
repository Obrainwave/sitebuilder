@extends('layouts.admin')

@section('title', 'Edit Page: ' . $page->title)
@section('header-title', 'Edit Page')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Page: {{ $page->title }}</h1>

    <form action="{{ route('admin.themes.pages.update', [$theme, $page]) }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="title" class="block text-base font-medium text-gray-700 mb-2">Page Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('title')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="page_type" class="block text-base font-medium text-gray-700 mb-2">Page Type</label>
            <select name="page_type" id="page_type" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="page" {{ old('page_type', $page->page_type) == 'page' ? 'selected' : '' }}>Page</option>
                <option value="blog" {{ old('page_type', $page->page_type) == 'blog' ? 'selected' : '' }}>Blog</option>
                <option value="landing" {{ old('page_type', $page->page_type) == 'landing' ? 'selected' : '' }}>Landing</option>
            </select>
            @error('page_type')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="default_order" class="block text-base font-medium text-gray-700 mb-2">Default Order</label>
            <input type="number" name="default_order" id="default_order" value="{{ old('default_order', $page->default_order) }}" min="0" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('default_order')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="menu_visible" value="1" {{ old('menu_visible', $page->menu_visible) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <span class="ml-2 text-base text-gray-700">Show in Navigation Menu</span>
            </label>
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.themes.pages.index', $theme) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                Update Page
            </button>
        </div>
    </form>
</div>
@endsection
