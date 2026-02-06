<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - {{ $website->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-6">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Under Maintenance</h1>
                <p class="text-gray-600">{{ $website->name }} is currently undergoing maintenance.</p>
            </div>

            @if($website->settings && $website->settings->maintenance_password)
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('website.maintenance.password', ['subdomain' => $website->subdomain]) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="maintenance_password" class="block text-sm font-medium text-gray-700 mb-2">Enter Password</label>
                        <input 
                            type="password" 
                            name="maintenance_password" 
                            id="maintenance_password" 
                            required
                            class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Maintenance password"
                        >
                    </div>
                    <button 
                        type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded"
                    >
                        Access Website
                    </button>
                </form>
            @else
                <p class="text-sm text-gray-500 text-center">Please check back soon.</p>
                <p class="text-sm text-gray-500 text-center mt-2">We apologize for any inconvenience.</p>
            @endif
        </div>
    </div>
</body>
</html>
