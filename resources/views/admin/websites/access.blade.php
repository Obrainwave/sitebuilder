@extends('layouts.admin')

@section('title', 'Access Restrictions - ' . $website->name)

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.websites.show', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Website</a>
        <h1 class="text-3xl font-bold text-gray-900">Access Restrictions: {{ $website->name }}</h1>
        <p class="text-gray-600 mt-1">Manage password protection, IP whitelist, and maintenance mode</p>
    </div>

    <form action="{{ route('admin.websites.access.update', $website) }}" method="POST" class="bg-white shadow rounded-lg p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Maintenance Mode -->
        <div>
            <label class="flex items-center">
                <input 
                    type="checkbox" 
                    name="maintenance_mode" 
                    value="1" 
                    {{ old('maintenance_mode', $website->settings->maintenance_mode) ? 'checked' : '' }} 
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                >
                <span class="ml-2 text-base text-gray-700">Enable Maintenance Mode</span>
            </label>
            <p class="mt-1 text-sm text-gray-500 ml-6">When enabled, the website will show a maintenance page to visitors</p>
        </div>

        <!-- Maintenance Password -->
        <div>
            <label for="maintenance_password" class="block text-base font-medium text-gray-700 mb-2">
                Maintenance Password
                <span class="text-sm text-gray-500 font-normal">(Optional - leave blank to disable password protection)</span>
            </label>
            <input 
                type="text" 
                name="maintenance_password" 
                id="maintenance_password" 
                value="{{ old('maintenance_password', $website->settings->maintenance_password) }}" 
                maxlength="255"
                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Enter password for maintenance mode access"
            >
            <p class="mt-1 text-sm text-gray-500">If set, visitors will need to enter this password to access the website during maintenance</p>
            @error('maintenance_password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- IP Whitelist -->
        <div>
            <label for="ip_whitelist" class="block text-base font-medium text-gray-700 mb-2">
                IP Whitelist
                <span class="text-sm text-gray-500 font-normal">(Optional - one IP per line or comma-separated)</span>
            </label>
            <textarea 
                name="ip_whitelist" 
                id="ip_whitelist" 
                rows="6"
                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="192.168.1.1&#10;10.0.0.1&#10;172.16.0.1"
            >{{ old('ip_whitelist', $website->settings->ip_whitelist ? implode("\n", $website->settings->ip_whitelist) : '') }}</textarea>
            <p class="mt-1 text-sm text-gray-500">Only these IP addresses will be able to access the website. Leave empty to allow all IPs.</p>
            @error('ip_whitelist')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-4 border-t">
            <a href="{{ route('admin.websites.show', $website) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                Save Access Restrictions
            </button>
        </div>
    </form>
</div>
@endsection
