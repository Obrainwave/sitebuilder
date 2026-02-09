<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $themePage = $theme->pages()->where('slug', 'home')->first();
        $pageContent = \App\Models\PageContent::where('website_id', $website->id)
            ->where('theme_page_id', $themePage->id)
            ->first();
        $sections = $pageContent ? ($pageContent->sections ?? []) : [];
    @endphp
    @include('components.seo-meta', ['seoMetadata' => $seoMetadata ?? null, 'website' => $website ?? null, 'page' => $themePage ?? null])
    
    <title>{{ $website->name ?? 'Bruno Mars' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Oswald', sans-serif;
        }
        [x-cloak] { display: none !important; }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
        
        /* Entrance Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-white text-black overflow-hidden h-[100dvh] w-full">

    <!-- Fixed Header -->
    <header class="fixed top-0 left-0 w-full py-2 md:py-4 px-4 md:px-12 border-b border-gray-100 z-[100] bg-white transition-colors duration-300" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            
            <!-- Mobile Menu Button (Hamburger) -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden z-50 relative focus:outline-none">
                <div class="w-6 h-0.5 bg-black mb-1.5 transition-all duration-300" :class="{ 'rotate-45 translate-y-2': mobileMenuOpen }"></div>
                <div class="w-6 h-0.5 bg-black mb-1.5 transition-all duration-300" :class="{ 'opacity-0': mobileMenuOpen }"></div>
                <div class="w-6 h-0.5 bg-black transition-all duration-300" :class="{ '-rotate-45 -translate-y-2': mobileMenuOpen }"></div>
            </button>

            <!-- Left Links (Desktop) -->
            <nav class="hidden md:flex gap-8 text-sm font-bold tracking-widest text-black">
                <a href="#tour" class="hover:opacity-70 transition-opacity">TOUR</a>
                <a href="#store" class="hover:opacity-70 transition-opacity">STORE</a>
            </nav>

            <!-- Center Brand -->
            <div class="text-2xl md:text-4xl font-bold tracking-tighter uppercase text-black absolute left-1/2 transform -translate-x-1/2 md:static md:transform-none">
                {{ $website->name ?? 'BRUNO MARS' }}
            </div>

            <!-- Right Links (Desktop) -->
            <nav class="hidden md:flex gap-8 text-sm font-bold tracking-widest text-black">
                <a href="#music" class="hover:opacity-70 transition-opacity">MUSIC</a>
                <a href="#subscribe" class="hover:opacity-70 transition-opacity">SUBSCRIBE</a>
            </nav>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-[-100%]"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-[-100%]"
             class="fixed inset-0 bg-white z-40 flex flex-col items-center justify-center space-y-8 text-2xl font-bold tracking-widest md:hidden">
            
            <a href="#tour" @click="mobileMenuOpen = false" class="hover:opacity-70">TOUR</a>
            <a href="#store" @click="mobileMenuOpen = false" class="hover:opacity-70">STORE</a>
            <a href="#music" @click="mobileMenuOpen = false" class="hover:opacity-70">MUSIC</a>
            <a href="#subscribe" @click="mobileMenuOpen = false" class="hover:opacity-70">SUBSCRIBE</a>
        </div>
    </header>

    <!-- Scroll Snap Container -->
    <div id="scroll-container" class="h-[100dvh] w-full overflow-y-scroll snap-y snap-mandatory no-scrollbar bg-white scroll-pe-0 scroll-smooth">
        
        <!-- SECTION 1: Tour / Store Grid -->
        <section class="h-[100dvh] w-full snap-start snap-always relative flex items-center justify-center bg-white px-4 md:px-12 pt-24 md:pt-22 pb-8 flex-shrink-0">
            <div class="reveal max-w-full w-full mx-auto flex flex-col md:flex-row justify-center items-center gap-4 md:gap-4 h-full">
                <!-- Column 1: Tour -->
                <div class="flex flex-col items-center text-center justify-center h-full w-full md:w-auto relative z-5">
                    <!-- Tour Poster Placeholder -->
                    <div class="h-[60vh] md:h-[75vh] w-fit bg-gray-100 mb-6 md:mb-8 relative group overflow-hidden mx-auto shadow-xl">
                        @if(isset($sections['tour_image']))
                            <img src="{{ Storage::url($sections['tour_image']) }}" alt="{{ $sections['tour_title'] ?? 'Tour' }}" class="h-full w-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                        @else
                            <img src="https://placehold.co/600x800/e2e2e2/000000?text={{ urlencode($sections['tour_title'] ?? 'TOUR') }}+POSTER" alt="Tour Poster" class="h-full w-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                        @endif
                    </div>
                    
                    <h2 class="text-xl md:text-xl font-normal tracking-widest mb-4 md:mb-4">{{ $sections['tour_title'] ?? 'TOUR' }}</h2>
                    
                    <a href="{{ $sections['tour_btn_url'] ?? '#tickets' }}" class="inline-block bg-black text-white px-12 md:px-12 py-2 md:py-2 text-sm md:text-sm font-normal tracking-widest uppercase hover:bg-gray-800 transition-colors shadow-lg relative z-30">
                        {{ $sections['tour_btn_text'] ?? 'TICKETS' }}
                    </a>
                </div>

                <!-- Column 2: Store/Vinyl (Hidden on Mobile) -->
                <div class="hidden md:flex flex-col items-center text-center justify-center h-full">
                    <!-- Vinyl Bundle Placeholder -->
                    <div class="h-[60vh] md:h-[75vh] w-fit bg-gray-100 mb-4 md:mb-8 relative group overflow-hidden mx-auto shadow-xl">
                        @if(isset($sections['store_image']))
                            <img src="{{ Storage::url($sections['store_image']) }}" alt="{{ $sections['store_title'] ?? 'Store' }}" class="h-full w-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                        @else
                            <img src="https://placehold.co/600x800/e2e2e2/000000?text={{ urlencode($sections['store_title'] ?? 'STORE') }}+BUNDLE" alt="Vinyl Bundle" class="h-full w-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                        @endif
                    </div>
                    
                    <h2 class="text-lg md:text-xl font-normal tracking-widest mb-2 md:mb-4">{{ $sections['store_title'] ?? 'STORE' }}</h2>
                    
                    <a href="{{ $sections['store_btn_url'] ?? '#preorder' }}" class="inline-block bg-black text-white px-8 md:px-12 py-2 md:py-2 text-xs md:text-sm font-normal tracking-widest uppercase hover:bg-gray-800 transition-colors">
                        {{ $sections['store_btn_text'] ?? 'PRE-ORDER EXCLUSIVE VINYL' }}
                    </a>
                </div>
            </div>
        </section>

        <!-- SECTION 2: Full Width Image (Collection) -->
        <section class="h-[100dvh] w-full snap-start snap-always relative bg-black flex items-end justify-center flex-shrink-0">
            <!-- Background Media -->
            @if(isset($sections['collection_bg_image']))
                @php
                    $mediaPath = $sections['collection_bg_image'];
                    $isVideo = str_ends_with($mediaPath, '.mp4') || str_ends_with($mediaPath, '.webm') || str_ends_with($mediaPath, '.ogg');
                @endphp
                @if($isVideo)
                    <video src="{{ Storage::url($mediaPath) }}" autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-80"></video>
                @else
                    <img src="{{ Storage::url($mediaPath) }}" alt="Collection Background" class="absolute inset-0 w-full h-full object-cover opacity-80">
                @endif
            @else
                <img src="https://placehold.co/1920x1080/000000/ffffff?text=THE+ROMANTIC+COLLECTION" alt="New Collection" class="absolute inset-0 w-full h-full object-cover opacity-80">
            @endif
            
            <!-- Content Overlay -->
            <div class="reveal relative z-10 w-full pb-24 md:pb-32 px-4">
                <div class="max-w-4xl mx-auto flex flex-col md:flex-row gap-8 items-center justify-center bg-black/30 backdrop-blur-md p-8 rounded-xl border border-white/10">
                    <div class="text-center text-white flex-1">
                        <h2 class="text-xl font-bold tracking-widest mb-4">{{ $sections['collection_left_title'] ?? 'TOUR (UPDATED)' }}</h2>
                        <a href="{{ $sections['collection_left_btn_url'] ?? '#tickets-new' }}" class="inline-block bg-white text-black px-12 py-3 text-sm font-bold tracking-widest uppercase hover:bg-gray-200 transition-colors w-full md:w-auto">
                            {{ $sections['collection_left_btn_text'] ?? 'GET TICKETS NOW' }}
                        </a>
                    </div>

                    <div class="hidden md:block w-px h-16 bg-white/30"></div>

                    <div class="text-center text-white flex-1">
                        <h2 class="text-xl font-bold tracking-widest mb-4">{{ $sections['collection_right_title'] ?? 'STORE (UPDATED)' }}</h2>
                        <a href="{{ $sections['collection_right_btn_url'] ?? '#preorder-new' }}" class="inline-block bg-white text-black px-12 py-3 text-sm font-bold tracking-widest uppercase hover:bg-gray-200 transition-colors w-full md:w-auto">
                            {{ $sections['collection_right_btn_text'] ?? 'SHOP NOW' }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: Full Width Image (New Era) & Footer -->
        <section class="h-[100dvh] w-full snap-start snap-always relative bg-white flex items-center justify-center flex-shrink-0">
             <!-- Background Media -->
             @if(isset($sections['new_era_bg_image']))
                @php
                    $mediaPath = $sections['new_era_bg_image'];
                    $isVideo = str_ends_with($mediaPath, '.mp4') || str_ends_with($mediaPath, '.webm') || str_ends_with($mediaPath, '.ogg');
                @endphp
                @if($isVideo)
                    <video src="{{ Storage::url($mediaPath) }}" autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover"></video>
                @else
                    <img src="{{ Storage::url($mediaPath) }}" alt="New Era Background" class="absolute inset-0 w-full h-full object-cover">
                @endif
             @else
                <img src="https://placehold.co/1920x1080/ffffff/000000?text=NEW+ERA+BEGINS" alt="New Era" class="absolute inset-0 w-full h-full object-cover">
             @endif
             
             <!-- Center Content -->
             <div class="reveal relative z-10 text-center">
                <h2 class="text-5xl md:text-8xl font-bold tracking-tighter uppercase mb-8 text-black mix-blend-multiply">{{ $sections['new_era_title'] ?? 'A NEW ERA' }}</h2>
                <a href="{{ $sections['new_era_btn_url'] ?? '#listen' }}" class="inline-block bg-black text-white px-16 py-4 text-lg font-bold tracking-widest uppercase hover:bg-gray-800 transition-colors shadow-2xl hover:shadow-xl transform hover:-translate-y-1 transition-all">
                    {{ $sections['new_era_btn_text'] ?? 'LISTEN NOW' }}
                </a>
            </div>

            <!-- Footer (Absolute) -->
            <footer class="absolute bottom-0 w-full py-6 border-t border-black/10 text-center text-xs text-gray-500 tracking-widest bg-white/80 backdrop-blur-sm z-20">
                &copy; {{ date('Y') }} {{ $website->name ?? 'Bruno Mars' }}. ALL RIGHTS RESERVED.
            </footer>
        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reveals = document.querySelectorAll('.reveal');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    } else {
                        // Optional: Reset animation when scrolling away to replay it
                         entry.target.classList.remove('active');
                    }
                });
            }, {
                threshold: 0.3 // Trigger when 30% of element is visible
            });

            reveals.forEach(reveal => observer.observe(reveal));
        });
    </script>
</body>
</html>