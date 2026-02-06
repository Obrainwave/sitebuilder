@php
    $themeSettingsService = new \App\Services\ThemeSettingsService();
    $themeSettings = $themeSettingsService->getThemeSettings($website);
    $footer = $themeSettings['footer'] ?? [];
    
    $footerBgColor = $footer['footer_background_color'] ?? '#1f2937';
    $footerTextColor = $footer['footer_text_color'] ?? '#ffffff';
    $footerCopyright = $footer['footer_copyright'] ?? '© 2024 Chime. All rights reserved.';
    $footerLink1Text = $footer['footer_link_1_text'] ?? 'About';
    $footerLink1Url = $footer['footer_link_1_url'] ?? '#';
    $footerLink2Text = $footer['footer_link_2_text'] ?? 'Privacy';
    $footerLink2Url = $footer['footer_link_2_url'] ?? '#';
    $footerLink3Text = $footer['footer_link_3_text'] ?? 'Terms';
    $footerLink3Url = $footer['footer_link_3_url'] ?? '#';
    
    // Get disclaimer from page content or settings
    $disclaimerText = $pageContent->sections['disclaimer_text'] ?? 
        ($website->name ?? 'Chime') . ' is a financial technology company, not a bank. Banking services provided by The Bancorp Bank, N.A. or Stride Bank, N.A.; Members FDIC.';
    $privacyLinkText = $pageContent->sections['privacy_link_text'] ?? 
        'Learn how we collect and use your information by visiting our Privacy Notice >';
@endphp
<!-- Footer -->
<footer class="py-12" style="background-color: {{ $footerBgColor }};">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <p style="color: {{ $footerTextColor }}; opacity: 0.8;">{{ $footerCopyright }}</p>
            </div>
            <div class="flex space-x-6">
                <a href="{{ $footerLink1Url }}" style="color: {{ $footerTextColor }}; opacity: 0.8;" class="hover:opacity-100 transition-opacity">{{ $footerLink1Text }}</a>
                <a href="{{ $footerLink2Url }}" style="color: {{ $footerTextColor }}; opacity: 0.8;" class="hover:opacity-100 transition-opacity">{{ $footerLink2Text }}</a>
                <a href="{{ $footerLink3Url }}" style="color: {{ $footerTextColor }}; opacity: 0.8;" class="hover:opacity-100 transition-opacity">{{ $footerLink3Text }}</a>
            </div>
        </div>
        
        <!-- Disclaimer -->
        <div class="mt-8 pt-8 border-t" style="border-color: rgba(255,255,255,0.1);">
            <p class="text-sm text-center" style="color: {{ $footerTextColor }}; opacity: 0.7;">
                {{ $disclaimerText }}
                <a href="#" class="underline hover:no-underline">{{ $privacyLinkText }}</a>
            </p>
        </div>
    </div>
</footer>
