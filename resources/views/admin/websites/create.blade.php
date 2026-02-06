@extends('layouts.admin')

@section('title', 'Create Website')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create New Website</h1>

    <form action="{{ route('admin.websites.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-base font-medium text-gray-700 mb-2">Website Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="subdomain" class="block text-base font-medium text-gray-700 mb-2">Subdomain</label>
            <div class="flex rounded-md shadow-sm">
                <input type="text" name="subdomain" id="subdomain" value="{{ old('subdomain') }}" required placeholder="mywebsite" class="flex-1 px-4 py-3 rounded-l-md border-gray-300 text-base focus:border-indigo-500 focus:ring-indigo-500">
                <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-50 px-4 text-gray-500 text-base">.yourdomain.com</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">Only lowercase letters, numbers, and hyphens allowed</p>
            @error('subdomain')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="theme_id" class="block text-base font-medium text-gray-700 mb-2">Theme</label>
            <select name="theme_id" id="theme_id" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select a theme</option>
                @foreach($themes as $theme)
                    <option value="{{ $theme->id }}" {{ old('theme_id') == $theme->id ? 'selected' : '' }}>{{ $theme->name }} ({{ $theme->category_slug }})</option>
                @endforeach
            </select>
            @error('theme_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="user_id" class="block text-base font-medium text-gray-700 mb-2">Owner (User)</label>
            <select name="user_id" id="user_id" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select a user</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
            @error('user_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="expiry_date" class="block text-base font-medium text-gray-700 mb-2">Expiry Date (Optional)</label>
            <input type="date" name="expiry_date" id="expiry_date" value="{{ old('expiry_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <p class="mt-1 text-sm text-gray-500">Leave blank for no expiry</p>
            @error('expiry_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.websites.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                Create Website
            </button>
        </div>
    </form>
</div>
@endsection
