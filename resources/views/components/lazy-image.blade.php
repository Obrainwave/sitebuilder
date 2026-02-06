@props([
    'src' => '',
    'alt' => '',
    'class' => '',
    'thumbnail' => null,
    'width' => null,
    'height' => null,
])

@php
    $thumbnail = $thumbnail ?? $attributes->get('data-thumbnail');
@endphp

<img 
    src="{{ $thumbnail ?? $src }}" 
    data-src="{{ $src }}"
    alt="{{ $alt }}"
    class="{{ $class }} lazy-image"
    loading="lazy"
    decoding="async"
    @if($width) width="{{ $width }}" @endif
    @if($height) height="{{ $height }}" @endif
    {{ $attributes->except(['data-thumbnail', 'src', 'alt', 'class', 'width', 'height']) }}
>

<script>
    // Lazy load images when they come into viewport
    document.addEventListener('DOMContentLoaded', function() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const dataSrc = img.getAttribute('data-src');
                        if (dataSrc) {
                            img.src = dataSrc;
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    }
                });
            });

            document.querySelectorAll('img.lazy-image[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for browsers without IntersectionObserver
            document.querySelectorAll('img.lazy-image[data-src]').forEach(img => {
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
            });
        }
    });
</script>
