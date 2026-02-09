@php
    $themeSettingsService = new \App\Services\ThemeSettingsService();
    $themeSettings = $themeSettingsService->getThemeSettings($website);
    $header = $themeSettings['header'] ?? [];

    $logoText = $header['logo_text'] ?? ($website->name ?? 'chime');
    $logoImage = $header['logo_image'] ?? null;
    $logoImagePath = $logoImage
        ? (str_starts_with($logoImage, 'websites/')
            ? asset('storage/' . $logoImage)
            : asset($logoImage))
        : null;
    $loginButtonText = $header['login_button_text'] ?? 'Log in';
    $getStartedButtonText = $header['get_started_button_text'] ?? 'Get started';
    $headerCenterLabel = $header['header_center_label'] ?? '';
    $headerCenterLabelColor = $header['header_center_label_color'] ?? ($header['header_text_color'] ?? '#1f2937');
    $headerBgColor = $header['header_background_color'] ?? '#ffffff';
    $headerTextColor = $header['header_text_color'] ?? '#1f2937';
    $primaryColor = $header['header_primary_color'] ?? ($header['header_background_color'] ?? '#00D9FF');
@endphp
<!-- Top Navigation -->
<header class="sticky top-0 z-50 shadow-sm" style="background-color: {{ $headerBgColor }};">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: Hamburger + Logo -->
            <div class="flex items-center space-x-4">
                <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-6 h-6" style="color: {{ $headerTextColor }};" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                @if ($logoImagePath)
                    <a href="/" class="flex items-center">
                        <img src="{{ $logoImagePath }}" alt="{{ $logoText }}" class="h-8">
                    </a>
                @else
                    <a href="/" class="text-2xl font-bold"
                        style="color: {{ $primaryColor }};">{{ $logoText }}</a>
                @endif
            </div>

            <!-- Center: Label -->
            @if ($headerCenterLabel)
                <div class="flex-1 flex items-center justify-center">
                    <h1 class="font-bold text-2xl" style="color: {{ $headerCenterLabelColor }};">
                        {{ $headerCenterLabel }}</h1>
                </div>
            @endif

            <!-- Right: Buttons -->
            {{-- <div class="flex items-center space-x-3">
                <a href="/"
                    class="px-6 py-2 rounded-lg font-semibold text-white hover:opacity-90 transition-opacity"
                    style="background-color: {{ $primaryColor }};">
                    {{ $getStartedButtonText }}
                </a>
            </div> --}}
        </div>
    </div>
</header>
