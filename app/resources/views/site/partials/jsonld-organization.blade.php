@php
    $org = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'GeneralContractor',
        'name' => setting('company.name', 'EDITREIA'),
        'legalName' => setting('company.legal_name'),
        'url' => route('home'),
        'logo' => asset('assets/img/logo-editreia.png'),
        'slogan' => setting('company.slogan'),
        'telephone' => setting('contact.phone'),
        'email' => setting('contact.email'),
        'taxID' => setting('company.nif'),
        'foundingDate' => setting('company.founded_year'),
        'address' => setting('contact.address') ? [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('contact.address'),
            'addressCountry' => 'AO',
        ] : null,
        'sameAs' => array_values(array_column(app(\App\Support\Settings::class)->socialLinks(), 'url')) ?: null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
