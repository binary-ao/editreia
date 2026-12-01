@extends('admin.layouts.app')

@section('title', 'Mensagens')
@section('breadcrumbs')<li>Mensagens</li>@endsection

@section('content')
<nav class="a-tabs" aria-label="Caixas">
    @foreach (['entrada' => 'Caixa de entrada', 'nao-lidas' => 'Não lidas', 'respondidas' => 'Respondidas', 'arquivo' => 'Arquivo'] as $key => $label)
        <a href="{{ route('admin.messages.index', ['caixa' => $key]) }}" class="{{ $box === $key ? 'active' : '' }}">{{ $label }}<span class="count">{{ $counts[$key] }}</span></a>
    @endforeach
</nav>

<form class="a-toolbar" method="get" action="{{ route('admin.messages.index') }}" role="search" data-no-lock>
    <input type="hidden" name="caixa" value="{{ $box }}">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" style="max-width:280px" placeholder="Nome, e-mail, empresa ou assunto" aria-label="Pesquisar">
    <select name="tipo" class="form-select" style="max-width:220px" aria-label="Tipo">
        <option value="">Todos os tipos</option>
        @foreach (\App\Enums\MessageType::cases() as $type)<option value="{{ $type->value }}" @selected(($filters['tipo'] ?? '') === $type->value)>{{ $type->label() }}</option>@endforeach
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search me-1"></i>Pesquisar</button>
    @if (array_filter($filters))<a href="{{ route('admin.messages.index', ['caixa' => $box]) }}" class="btn btn-link">Limpar</a>@endif
</form>

<div class="a-card">
    @if ($messages->isEmpty())
        <div class="a-empty"><i class="far fa-envelope-open"></i>Sem mensagens nesta caixa.</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th>Remetente</th><th>Assunto</th><th>Tipo</th><th>Estado</th><th class="text-end">Recebida</th></tr></thead>
                <tbody>
                @foreach ($messages as $message)
                    <tr class="{{ $message->read_at ? '' : 'a-unread' }}">
                        <td data-label="Remetente"><a href="{{ route('admin.messages.show', $message) }}" class="a-title">{{ $message->name }}</a>
                            <div class="small text-muted">{{ $message->company ? $message->company.' · ' : '' }}{{ $message->email }}</div></td>
                        <td data-label="Assunto">{{ \Illuminate\Support\Str::limit($message->subject, 60) }}
                            @if ($message->service_label)<div class="small text-muted">{{ $message->service_label }}</div>@endif</td>
                        <td data-label="Tipo"><span class="a-badge a-badge--info">{{ $message->type->label() }}</span></td>
                        <td data-label="Estado"><span class="badge text-bg-{{ $message->statusColor() }}">{{ $message->statusLabel() }}</span></td>
                        <td data-label="Recebida" class="text-end small text-muted text-nowrap" title="{{ $message->created_at->format('d/m/Y H:i') }}">{{ $message->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
