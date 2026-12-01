@props(['seo' => null])
@php($seo = $seo ?? \App\Support\Seo::make())
<title>{{ $seo->fullTitle() }}</title>
@if ($seo->metaDescription())
    <meta name="description" content="{{ $seo->metaDescription() }}">
@endif
<meta name="robots" content="{{ $seo->robots() }}">
<link rel="canonical" href="{{ $seo->canonicalUrl() }}">
<meta property="og:locale" content="pt_AO">
<meta property="og:site_name" content="{{ setting('company.name', 'EDITREIA') }}">
<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:title" content="{{ $seo->fullTitle() }}">
@if ($seo->metaDescription())
    <meta property="og:description" content="{{ $seo->metaDescription() }}">
@endif
<meta property="og:url" content="{{ $seo->canonicalUrl() }}">
<meta property="og:image" content="{{ $seo->imageUrl() }}">
<meta name="twitter:card" content="summary_large_image">
@if (setting('seo.google_verification'))
    <meta name="google-site-verification" content="{{ setting('seo.google_verification') }}">
@endif
