<?php

namespace App\Http\Requests\Site;

use App\Enums\MessageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    /** Tempo mínimo (segundos) entre abrir a página e enviar: humanos demoram mais. */
    private const MIN_SECONDS = 3;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;

        $this->merge([
            'name' => $clean($this->input('name')),
            'company' => $clean($this->input('company')),
            'email' => is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : null,
            'phone' => $clean($this->input('phone')),
            'subject' => $clean($this->input('subject')),
            'message' => is_string($this->input('message')) ? trim(strip_tags($this->input('message'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(MessageType::class)],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s.-]{7,30}$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'tipo de pedido',
            'name' => 'nome',
            'company' => 'empresa',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'subject' => 'assunto',
            'service_id' => 'tipo de serviço',
            'message' => 'mensagem',
            'consent' => 'consentimento',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Indique um número de telefone válido (apenas dígitos, espaços e +).',
            'consent.accepted' => 'Para enviarmos uma resposta precisamos do seu consentimento para tratar estes dados.',
        ];
    }

    /** Honeypot preenchido ou envio demasiado rápido. */
    public function isSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        $started = (int) $this->session()->get('contact_form_started_at', 0);

        return $started > 0 && (now()->timestamp - $started) < self::MIN_SECONDS;
    }
}
