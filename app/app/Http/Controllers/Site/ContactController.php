<?php

namespace App\Http\Controllers\Site;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $page = Page::findPublished('contactos');
        $type = MessageType::tryFrom((string) $request->query('tipo')) ?? MessageType::Contact;

        $request->session()->put('contact_form_started_at', now()->timestamp);

        return view('site.contact', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Contactos'),
            'services' => Service::published()->ordered()->get(['id', 'title']),
            'type' => $type,
            'selectedService' => (int) $request->query('servico'),
            'privacy' => Page::published()->where('slug', 'politica-de-privacidade')->value('slug'),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Anti-spam silencioso: o robô recebe a mesma resposta de sucesso, mas nada é gravado.
        if ($request->isSpam()) {
            Log::info('Formulário de contacto: envio descartado pelo filtro anti-spam.', ['ip' => $request->ip()]);

            return redirect()->route('contact')->with('contact_success', true);
        }

        $data = $request->validated();
        $service = ! empty($data['service_id']) ? Service::published()->find($data['service_id']) : null;

        $message = ContactMessage::create([
            'type' => $data['type'],
            'name' => $data['name'],
            'company' => $data['company'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'service_id' => $service?->id,
            'service_label' => $service?->title,
            'message' => $data['message'],
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        $recipient = config('mail.admin_notify') ?: setting('contact.notify_email') ?: setting('contact.email');
        if ($recipient) {
            try {
                Mail::to($recipient)->send(new NewContactMessage($message));
            } catch (Throwable $e) {
                // A mensagem fica guardada mesmo que o envio de e-mail falhe (ex.: SMTP não configurado).
                Log::warning('Falha ao enviar notificação de contacto: '.$e->getMessage(), ['message_id' => $message->id]);
            }
        }

        $request->session()->forget('contact_form_started_at');

        return redirect()->route('contact')->with('contact_success', true);
    }
}
