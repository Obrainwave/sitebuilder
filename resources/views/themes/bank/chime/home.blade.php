<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        // Fallback for render_safe_html if helper not loaded
        if (!function_exists('render_safe_html')) {
            function render_safe_html($content) {
                return strip_tags($content ?? '');
            }
        }
    @endphp
    @php
        $themePage = isset($themePage)
            ? $themePage
            : (isset($theme)
                ? $theme->pages()->where('slug', 'home')->first()
                : null);

        // Get website branding (logo, favicon)
        $brandingService = new \App\Services\ThemeSettingsService();
        $branding = $brandingService->getWebsiteBranding($website);
        $favicon = $branding['favicon'] ?? null;
        $faviconPath = $favicon
            ? (str_starts_with($favicon, 'websites/')
                ? asset('storage/' . $favicon)
                : asset($favicon))
            : null;

        // Get theme settings for header (button text)
        $themeSettings = $brandingService->getThemeSettings($website);
        $header = $themeSettings['header'] ?? [];
        $getStartedButtonText = $header['get_started_button_text'] ?? 'Get started';

        // Get section values from pageContent
        $sections = $pageContent && isset($pageContent->sections) ? $pageContent->sections : [];

        // Hero section
        $heroHeading = $sections['hero_heading'] ?? 'The #1 most loved banking app.';
        $heroBackgroundColor = $sections['hero_background_color'] ?? '#00D9FF';
        $heroTextColor = $sections['hero_text_color'] ?? '#ffffff';
        $heroImage = $sections['hero_image'] ?? 'bank/chime-hero-image.webp';
        $heroImagePath = str_starts_with($heroImage, 'websites/') ? asset('storage/' . $heroImage) : asset($heroImage);

        // Hero content section
        $emailPlaceholder = $sections['email_placeholder'] ?? 'Enter your email';
        $getStartedButtonColor = $sections['get_started_button_color'] ?? '#006B7D';
        $accountLinkText = $sections['account_link_text'] ?? 'Already have an account >';

        // Features section
        $featuresHeading = $sections['features_heading'] ?? 'Banking made simple';
        $featuresSubheading =
            $sections['features_subheading'] ?? 'Everything you need to manage your money, all in one place.';
        $featuresBgColor = $sections['features_background_color'] ?? '#ffffff';
        $featuresTextColor = $sections['features_text_color'] ?? '#1f2937';
        $feature1Title = $sections['feature_1_title'] ?? 'No hidden fees';
        $feature1Desc =
            $sections['feature_1_description'] ??
            'No monthly fees, no overdraft fees, no minimum balance requirements.';
        $feature1Icon = $sections['feature_1_icon'] ?? null;
        $feature1IconPath = $feature1Icon
            ? (str_starts_with($feature1Icon, 'websites/')
                ? asset('storage/' . $feature1Icon)
                : asset($feature1Icon))
            : null;
        $feature2Title = $sections['feature_2_title'] ?? 'Get paid early';
        $feature2Desc =
            $sections['feature_2_description'] ?? 'Get your paycheck up to 2 days early with direct deposit.';
        $feature2Icon = $sections['feature_2_icon'] ?? null;
        $feature2IconPath = $feature2Icon
            ? (str_starts_with($feature2Icon, 'websites/')
                ? asset('storage/' . $feature2Icon)
                : asset($feature2Icon))
            : null;
        $feature3Title = $sections['feature_3_title'] ?? 'Save automatically';
        $feature3Desc = $sections['feature_3_description'] ?? 'Round up purchases and save the change automatically.';
        $feature3Icon = $sections['feature_3_icon'] ?? null;
        $feature3IconPath = $feature3Icon
            ? (str_starts_with($feature3Icon, 'websites/')
                ? asset('storage/' . $feature3Icon)
                : asset($feature3Icon))
            : null;

        // Stats section
        $statsBgColor = $sections['stats_background_color'] ?? '#f9fafb';
        $stat1Number = $sections['stat_1_number'] ?? '20M+';
        $stat1Label = $sections['stat_1_label'] ?? 'Members';
        $stat2Number = $sections['stat_2_number'] ?? '$200B+';
        $stat2Label = $sections['stat_2_label'] ?? 'Annual transactions';
        $stat3Number = $sections['stat_3_number'] ?? '4.8';
        $stat3Label = $sections['stat_3_label'] ?? 'App Store Rating';

        // Testimonials section
        $testimonialsHeading = $sections['testimonials_heading'] ?? 'Loved by millions';
        $testimonialsBgColor = $sections['testimonials_background_color'] ?? '#ffffff';
        $testimonial1Text =
            $sections['testimonial_1_text'] ??
            'Chime has changed how I manage my money. No fees, early payday, and automatic savings - what more could you ask for?';
        $testimonial1Author = $sections['testimonial_1_author'] ?? 'Sarah M.';
        $testimonial1Rating = $sections['testimonial_1_rating'] ?? '5';
        $testimonial2Text =
            $sections['testimonial_2_text'] ??
            'The best banking app I\'ve ever used. Simple, fast, and actually helps me save money.';
        $testimonial2Author = $sections['testimonial_2_author'] ?? 'John D.';
        $testimonial2Rating = $sections['testimonial_2_rating'] ?? '5';

        // CTA section
        $ctaHeading = $sections['cta_heading'] ?? 'Ready to get started?';
        $ctaText = $sections['cta_text'] ?? 'Join millions of people who are already using our banking app.';
        $ctaButtonText = $sections['cta_button_text'] ?? 'Get started';
        $ctaBgColor = $sections['cta_background_color'] ?? '#00D9FF';
        $ctaTextColor = $sections['cta_text_color'] ?? '#ffffff';
        $ctaButtonColor = $sections['cta_button_color'] ?? '#006B7D';

        // Disclaimer section
        $disclaimerText =
            $sections['disclaimer_text'] ??
            ($website->name ?? 'Chime') .
                ' is a financial technology company, not a bank. Banking services provided by The Bancorp Bank, N.A. or Stride Bank, N.A.; Members FDIC.';
        $privacyLinkText =
            $sections['privacy_link_text'] ??
            'Learn how we collect and use your information by visiting our Privacy Notice >';
    @endphp
    <title>{{ $website->name ?? 'Website' }}</title>
    @if ($faviconPath)
        <link rel="icon" type="image/x-icon" href="{{ $faviconPath }}">
    @endif
    @if (isset($seoMetadata) || (isset($website) && isset($themePage)))
        @include('components.seo-meta', [
            'seoMetadata' => $seoMetadata ?? null,
            'website' => $website ?? null,
            'page' => $themePage ?? null,
        ])
    @endif
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        :root {
            --primary-color: {{ $heroBackgroundColor }};
            --secondary-color: {{ $getStartedButtonColor }};
            --text-color: {{ $heroTextColor }};
        }
    </style>
</head>

<body class="bg-white">
    @include('themes.bank.chime.components.header')

    <!-- Main Hero Section -->
    <main class="relative overflow-hidden min-h-screen" style="background-color: {{ $heroBackgroundColor }};">
        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen relative z-10">
            <!-- Hero Image Section -->
            <div class="relative flex items-center justify-center px-6 sm:px-8 lg:px-12 py-16 lg:py-24">
                <div class="relative max-w-2xl w-full">
                    <!-- Hero Image -->
                    <div class="relative z-10">
                        @php
                            $isVideo = $heroImage && (str_ends_with($heroImage, '.mp4') || str_ends_with($heroImage, '.webm') || str_ends_with($heroImage, '.ogg'));
                        @endphp
                        @if($isVideo)
                            <video src="{{ $heroImagePath }}" autoplay loop muted playsinline class="w-full h-auto max-h-[500px] rounded-2xl shadow-2xl object-cover scale-110"></video>
                        @else
                            <img src="{{ $heroImagePath }}" alt="{{ $website->name ?? 'Hero Image' }}"
                                class="w-full h-auto rounded-2xl shadow-2xl object-contain scale-110">
                        @endif
                    </div>

                </div>
            </div>

            <!-- Hero Content Section -->
            <div class="flex flex-col justify-center px-6 sm:px-8 lg:px-12 xl:px-16 py-8 lg:py-12">
                <div class="max-w-xl mx-auto lg:mx-0">
                    <!-- Main Heading -->
                    <h1 class="text-1xl sm:text-2xl lg:text-3xl font-bold mb-8 leading-tight"
                        style="color: {{ $heroTextColor }};">
                        {!! render_safe_html($heroHeading) !!}
                    </h1>

                    <!-- Multi-Step Registration Form -->
                    <div class="mb-6">
                        @include('components.multi-step-registration-form', [
                            'website' => $website,
                            'pageContent' => $pageContent,
                            'heroBackgroundColor' => $heroBackgroundColor,
                            'heroTextColor' => $heroTextColor,
                            'emailPlaceholder' => $emailPlaceholder,
                            'getStartedButtonColor' => $getStartedButtonColor,
                            'getStartedButtonText' => $getStartedButtonText,
                        ])
                    </div>

                    <!-- Already have account link -->
                    {{-- <a href="#" class="text-base font-medium hover:underline mb-8 inline-block"
                        style="color: {{ $heroTextColor }};">
                        {{ $accountLinkText }}
                    </a> --}}

                    <!-- Disclaimer -->
                    {{-- <p class="text-sm leading-relaxed opacity-90" style="color: {{ $heroTextColor }};">
                        {!! render_safe_html($disclaimerText) !!}
                        <a href="#" class="underline hover:no-underline">{!! render_safe_html($privacyLinkText) !!}</a>
                    </p> --}}
                </div>
            </div>
        </div>
    </main>

    <!-- Features Section -->
    <section class="py-20" style="background-color: {{ $featuresBgColor }};">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4" style="color: {{ $featuresTextColor }};">{!! render_safe_html($featuresHeading) !!}
                </h2>
                <p class="text-xl" style="color: {{ $featuresTextColor }}; opacity: 0.8;">{!! render_safe_html($featuresSubheading) !!}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center">
                    @if ($feature1IconPath)
                        <div class="mb-4 flex justify-center">
                            <img src="{{ $feature1IconPath }}" alt="{{ $feature1Title }}"
                                class="h-16 w-16 object-contain">
                        </div>
                    @endif
                    <h3 class="text-2xl font-bold mb-3" style="color: {{ $featuresTextColor }};">
                        {!! render_safe_html($feature1Title) !!}
                    </h3>
                    <p style="color: {{ $featuresTextColor }}; opacity: 0.7;">{!! render_safe_html($feature1Desc) !!}</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    @if ($feature2IconPath)
                        <div class="mb-4 flex justify-center">
                            <img src="{{ $feature2IconPath }}" alt="{{ $feature2Title }}"
                                class="h-16 w-16 object-contain">
                        </div>
                    @endif
                    <h3 class="text-2xl font-bold mb-3" style="color: {{ $featuresTextColor }};">
                        {!! render_safe_html($feature2Title) !!}
                    </h3>
                    <p style="color: {{ $featuresTextColor }}; opacity: 0.7;">{!! render_safe_html($feature2Desc) !!}</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    @if ($feature3IconPath)
                        <div class="mb-4 flex justify-center">
                            <img src="{{ $feature3IconPath }}" alt="{{ $feature3Title }}"
                                class="h-16 w-16 object-contain">
                        </div>
                    @endif
                    <h3 class="text-2xl font-bold mb-3" style="color: {{ $featuresTextColor }};">
                        {!! render_safe_html($feature3Title) !!}
                    </h3>
                    <p style="color: {{ $featuresTextColor }}; opacity: 0.7;">{!! render_safe_html($feature3Desc) !!}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16" style="background-color: {{ $statsBgColor }};">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-5xl font-bold mb-2" style="color: {{ $heroBackgroundColor }};">
                        {{ $stat1Number }}</div>
                    <div class="text-lg text-gray-600">{{ $stat1Label }}</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2" style="color: {{ $heroBackgroundColor }};">
                        {{ $stat2Number }}</div>
                    <div class="text-lg text-gray-600">{{ $stat2Label }}</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2" style="color: {{ $heroBackgroundColor }};">
                        {{ $stat3Number }}</div>
                    <div class="text-lg text-gray-600">{{ $stat3Label }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20" style="background-color: {{ $testimonialsBgColor }};">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">{!! render_safe_html($testimonialsHeading) !!}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        @for ($i = 0; $i < (int) $testimonial1Rating; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-4 italic">"{!! render_safe_html($testimonial1Text) !!}"</p>
                    <p class="font-semibold text-gray-900">— {{ $testimonial1Author }}</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        @for ($i = 0; $i < (int) $testimonial2Rating; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-4 italic">"{!! render_safe_html($testimonial2Text) !!}"</p>
                    <p class="font-semibold text-gray-900">— {{ $testimonial2Author }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20" style="background-color: {{ $ctaBgColor }};">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-4" style="color: {{ $ctaTextColor }};">{!! render_safe_html($ctaHeading) !!}</h2>
            <p class="text-xl mb-8" style="color: {{ $ctaTextColor }}; opacity: 0.9;">{!! render_safe_html($ctaText) !!}</p>
            <button class="px-8 py-4 rounded-lg font-semibold text-white hover:opacity-90 transition-opacity text-lg"
                style="background-color: {{ $ctaButtonColor }};">
                {{ $ctaButtonText }}
            </button>
        </div>
    </section>

    @include('themes.bank.chime.components.footer')
</body>

</html>
