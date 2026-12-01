@props(['org'])
@php($tag = $org->website ? 'a' : 'div')
<{{ $tag }} class="ed-logo-card" @if ($org->website) href="{{ $org->website }}" target="_blank" rel="noopener" @endif>
    @if ($org->logo)
        <x-img :media="$org->logo" size="thumb" :alt="$org->name" />
        <span class="visually-hidden">{{ $org->name }}</span>
    @else
        <span class="ed-monogram" aria-hidden="true">{{ $org->monogram() }}</span>
        <span class="ed-logo-card__name">{{ $org->name }}</span>
        @if ($org->region)
            <span class="ed-logo-card__region">{{ $org->region }}</span>
        @endif
    @endif
</{{ $tag }}>
