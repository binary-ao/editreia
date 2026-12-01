@props(['service', 'headingLevel' => 'h3'])
<article class="ed-service-card">
    <div class="ed-service-card__media">
        <x-img :media="$service->image" size="medium" :alt="$service->image?->altText($service->title)" sizes="(min-width: 1200px) 33vw, (min-width: 768px) 50vw, 100vw" />
    </div>
    <div class="ed-service-card__body">
        <span class="ed-service-card__icon" aria-hidden="true"><i class="{{ $service->icon ?: 'fas fa-hard-hat' }}"></i></span>
        <{{ $headingLevel }}><a href="{{ route('services.show', $service->slug) }}" class="stretched-link">{{ $service->title }}</a></{{ $headingLevel }}>
        @if ($service->excerpt)
            <p>{{ $service->excerpt }}</p>
        @endif
        <span class="link-arrow" aria-hidden="true">Saber mais <i class="fas fa-arrow-right"></i></span>
    </div>
</article>
