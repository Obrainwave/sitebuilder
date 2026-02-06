@php
    $seoMetadata = $seoMetadata ?? null;
    $website = $website ?? null;
    $page = $page ?? null;
    
    if (!$seoMetadata && $website && $page) {
        $seoMetadata = \App\Models\SeoMetadata::where('website_id', $website->id)
            ->where('theme_page_id', $page->id)
            ->first();
    }
    
    $metaTitle = $seoMetadata ? ($seoMetadata->meta_title ?? ($page->title ?? '')) : ($page ? ($page->title ?? '') : '');
    $metaDescription = $seoMetadata ? ($seoMetadata->meta_description ?? '') : '';
    $keywords = $seoMetadata ? ($seoMetadata->keywords ?? '') : '';
    $canonicalUrl = $seoMetadata ? ($seoMetadata->canonical_url ?? '') : '';
    $ogImage = $seoMetadata && $seoMetadata->og_image ? asset('storage/' . $seoMetadata->og_image) : '';
    $indexable = $seoMetadata ? ($seoMetadata->indexable ?? true) : true;
    
    $baseUrl = 'https://' . ($website->subdomain ?? '') . '.yourdomain.com';
    $pageUrl = $baseUrl . '/' . ($page->slug ?? '');
@endphp

<!-- Primary Meta Tags -->
@if($metaTitle)
    <title>{{ $metaTitle }}</title>
    <meta name="title" content="{{ $metaTitle }}">
@endif

@if($metaDescription)
    <meta name="description" content="{{ $metaDescription }}">
@endif

@if($keywords)
    <meta name="keywords" content="{{ $keywords }}">
@endif

@if(!$indexable)
    <meta name="robots" content="noindex, nofollow">
@endif

@if($canonicalUrl)
    <link rel="canonical" href="{{ $canonicalUrl }}">
@elseif($pageUrl)
    <link rel="canonical" href="{{ $pageUrl }}">
@endif

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
@if($metaTitle)
    <meta property="og:title" content="{{ $metaTitle }}">
@endif
@if($metaDescription)
    <meta property="og:description" content="{{ $metaDescription }}">
@endif
@if($pageUrl)
    <meta property="og:url" content="{{ $pageUrl }}">
@endif
@if($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif
@if($website)
    <meta property="og:site_name" content="{{ $website->name }}">
@endif

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
@if($metaTitle)
    <meta name="twitter:title" content="{{ $metaTitle }}">
@endif
@if($metaDescription)
    <meta name="twitter:description" content="{{ $metaDescription }}">
@endif
@if($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}">
@endif

<!-- Structured Data (JSON-LD) -->
@if($website && $page && method_exists($page, 'getCreatedAtAttribute') && $page->created_at && $page->updated_at)
@php
    try {
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $metaTitle ?: ($page->title ?? ''),
            'url' => $pageUrl,
            'inLanguage' => 'en',
            'datePublished' => $page->created_at->toIso8601String(),
            'dateModified' => $page->updated_at->toIso8601String()
        ];
        
        if ($metaDescription) {
            $structuredData['description'] = $metaDescription;
        }
        
        if ($website->name) {
            $structuredData['isPartOf'] = [
                '@type' => 'WebSite',
                'name' => $website->name,
                'url' => $baseUrl
            ];
        }
    } catch (\Exception $e) {
        $structuredData = null;
    }
@endphp
@if(isset($structuredData))
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endif
@endif
