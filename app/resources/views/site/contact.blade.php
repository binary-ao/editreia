@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Contactos'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Contactos' => null]" />

<section class="section-y">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4">
                <span class="ed-eyebrow">Fale connosco</span>
                <h2 class="ed-section-title">Estamos disponíveis</h2>
                @if ($page && $page->body)
                    <div class="prose mb-4">{!! $page->body !!}</div>
                @endif
                <div class="d-grid gap-3">
                    @if (setting('contact.address'))
                        <div class="ed-contact-item">
                            <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                            <div><h3>Morada</h3><p>{!! nl2br(e(setting('contact.address'))) !!}</p></div>
                        </div>
                    @endif
                    @if (setting('contact.phone') || setting('contact.phone_secondary'))
                        <div class="ed-contact-item">
                            <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                            <div>
                                <h3>Telefone</h3>
                                @if (setting('contact.phone'))<a href="tel:{{ phone_href(setting('contact.phone')) }}">{{ setting('contact.phone') }}</a><br>@endif
                                @if (setting('contact.phone_secondary'))<a href="tel:{{ phone_href(setting('contact.phone_secondary')) }}">{{ setting('contact.phone_secondary') }}</a>@endif
                            </div>
                        </div>
                    @endif
                    @if (setting('contact.whatsapp'))
                        <div class="ed-contact-item">
                            <span class="ed-contact-item__icon" aria-hidden="true" style="background:#1fa855"><i class="fab fa-whatsapp"></i></span>
                            <div><h3>WhatsApp</h3><a href="https://wa.me/{{ ltrim(phone_href(setting('contact.whatsapp')), '+') }}" target="_blank" rel="noopener">{{ setting('contact.whatsapp') }}</a></div>
                        </div>
                    @endif
                    @if (setting('contact.email'))
                        <div class="ed-contact-item">
                            <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                            <div><h3>E-mail</h3><a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></div>
                        </div>
                    @endif
                    @if (setting('contact.hours'))
                        <div class="ed-contact-item">
                            <span class="ed-contact-item__icon" aria-hidden="true"><i class="far fa-clock"></i></span>
                            <div><h3>Horário</h3><p>{{ setting('contact.hours') }}</p></div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-8" id="formulario">
                <div class="ed-form-card">
                    <h2 class="h3 text-uppercase mb-2">Envie-nos uma mensagem</h2>
                    <p class="mb-4">Para pedidos de orçamento, descreva o tipo de obra, a localização e o prazo pretendido. Respondemos com a maior brevidade possível.</p>

                    @if (session('contact_success'))
                        <div class="ed-alert ed-alert--success" role="status">
                            <i class="fas fa-check-circle mt-1" aria-hidden="true"></i>
                            <div><strong>Mensagem enviada com sucesso.</strong><br>Obrigado pelo contacto. A nossa equipa responderá brevemente.</div>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="ed-alert ed-alert--error" role="alert">
                            <i class="fas fa-exclamation-triangle mt-1" aria-hidden="true"></i>
                            <div><strong>Verifique os campos assinalados.</strong></div>
                        </div>
                    @endif

                    <form method="post" action="{{ route('contact.store') }}" class="ed-form js-validate" novalidate>
                        @csrf
                        {{-- Honeypot anti-spam: invisível para pessoas --}}
                        <div class="ed-hp" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="type">Tipo de pedido <span class="req">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    @foreach (\App\Enums\MessageType::cases() as $option)
                                        <option value="{{ $option->value }}" @selected(old('type', $type->value) === $option->value)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="service_id">Tipo de serviço</label>
                                <select class="form-select @error('service_id') is-invalid @enderror" id="service_id" name="service_id">
                                    <option value="">— Seleccione (opcional) —</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected((int) old('service_id', $selectedService) === $service->id)>{{ $service->title }}</option>
                                    @endforeach
                                </select>
                                @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nome <span class="req">*</span></label>
                                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="120" autocomplete="name">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="company">Empresa / instituição</label>
                                <input class="form-control @error('company') is-invalid @enderror" id="company" name="company" value="{{ old('company') }}" maxlength="150" autocomplete="organization">
                                @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">E-mail <span class="req">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Telefone <span class="req">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="30" pattern="[0-9+()\s.\-]{7,30}" autocomplete="tel" placeholder="+244 9XX XXX XXX">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="subject">Assunto <span class="req">*</span></label>
                                <input class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required minlength="3" maxlength="150">
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">Mensagem <span class="req">*</span></label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" required minlength="10" maxlength="5000">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" value="1" id="consent" name="consent" required @checked(old('consent'))>
                                    <label class="form-check-label" for="consent">
                                        Autorizo a {{ setting('company.name', 'EDITREIA') }} a utilizar estes dados para responder ao meu pedido.
                                        @if ($privacy)<a href="{{ route('pages.show', $privacy) }}" target="_blank">Política de privacidade</a>.@endif
                                    </label>
                                    @error('consent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-two"><span class="js-label">Enviar mensagem</span> <i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if (setting('contact.map_query'))
            <div class="ed-map mt-5">
                <iframe src="https://www.google.com/maps?q={{ urlencode(setting('contact.map_query')) }}&output=embed" title="Localização da {{ setting('company.name', 'EDITREIA') }} no mapa" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @endif
    </div>
</section>
@endsection
