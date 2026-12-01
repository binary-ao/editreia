{{--
    Imagem responsiva a partir da biblioteca de media.
    <x-img :media="$m" size="medium" alt="..." class="..." :lazy="true" sizes="(min-width: 992px) 50vw, 100vw" />
--}}
@props(['media' => null, 'size' => 'medium', 'alt' => null, 'lazy' => true, 'sizes' => null, 'fallback' => null])
@if ($media)
    @php
        $variants = $media->variants ?? [];
        $srcset = [];
        if (isset($variants['thumb'])) { $srcset[] = $media->url('thumb').' 480w'; }
        if (isset($variants['medium'])) { $srcset[] = $media->url('medium').' 1200w'; }
        if ($media->width && ! $media->isSvg()) { $srcset[] = $media->url().' '.$media->width.'w'; }
        $src = $media->url($size);
    @endphp
    <img src="{{ $src }}"
         @if (count($srcset) > 1) srcset="{{ implode(', ', $srcset) }}" sizes="{{ $sizes ?? '100vw' }}" @endif
         alt="{{ $alt ?? $media->altText() }}"
         @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
         @if ($lazy) loading="lazy" decoding="async" @else fetchpriority="high" @endif
         {{ $attributes }}>
@elseif ($fallback)
    <img src="{{ asset($fallback) }}" alt="{{ $alt ?? '' }}" @if ($lazy) loading="lazy" @endif {{ $attributes }}>
@endif
