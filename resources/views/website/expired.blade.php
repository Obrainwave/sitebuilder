<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Expired - {{ $website->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
            <svg class="w-16 h-16 mx-auto text-red-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Website Expired</h1>
            <p class="text-gray-600 mb-4">{{ $website->name }} has expired.</p>
            @if($website->expiry_date)
                <p class="text-sm text-gray-500 mb-6">Expired on: {{ $website->expiry_date->format('F d, Y') }}</p>
            @endif
            <p class="text-sm text-gray-500">Please contact the website administrator to renew access.</p>
        </div>
    </div>
</body>
</html>
