{{-- Chamada à acção reutilizada nas páginas internas. --}}
<section class="ed-cta" aria-labelledby="cta-inner-title">
    <div class="container ed-cta__inner">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8">
                <h2 id="cta-inner-title">{{ $ctaTitle ?? setting('home.cta_title', 'Tem um projecto em mente?') }}</h2>
                @if (setting('home.cta_text'))<p>{{ setting('home.cta_text') }}</p>@endif
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact', array_filter(['tipo' => 'orcamento', 'servico' => $ctaService ?? null])) }}#formulario" class="btn btn-light-ed">Solicitar proposta <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
