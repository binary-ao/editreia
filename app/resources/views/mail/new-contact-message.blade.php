Nova mensagem recebida através do website {{ setting('company.name', 'EDITREIA') }}.

Tipo: {{ $contactMessage->type->label() }}
Nome: {{ $contactMessage->name }}
@if ($contactMessage->company)
Empresa: {{ $contactMessage->company }}
@endif
E-mail: {{ $contactMessage->email }}
Telefone: {{ $contactMessage->phone }}
@if ($contactMessage->service_label)
Serviço: {{ $contactMessage->service_label }}
@endif
Assunto: {{ $contactMessage->subject }}

Mensagem:
{{ $contactMessage->message }}

---
Ver no painel: {{ route('admin.messages.show', $contactMessage) }}
Recebida em {{ $contactMessage->created_at->format('d/m/Y H:i') }}
