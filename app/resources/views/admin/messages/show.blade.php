@extends('admin.layouts.app')

@section('title', $message->subject)
@section('breadcrumbs')<li><a href="{{ route('admin.messages.index') }}">Mensagens</a></li><li>{{ $message->name }}</li>@endsection

@php
    $action = function (string $name, string $label, string $icon, string $class = 'btn-light') use ($message) {
        return '<form method="post" action="'.e(route('admin.messages.update', $message)).'" class="d-inline">'
            .csrf_field().method_field('PATCH')
            .'<input type="hidden" name="action" value="'.$name.'">'
            .'<button type="submit" class="btn btn-sm '.$class.'"><i class="'.$icon.' me-1"></i>'.e($label).'</button></form>';
    };
@endphp

@section('content')
<div class="a-form-grid">
    <div class="a-card">
        <div class="a-card__head">
            <div>
                <span class="a-badge a-badge--info">{{ $message->type->label() }}</span>
                <span class="badge text-bg-{{ $message->statusColor() }}">{{ $message->statusLabel() }}</span>
            </div>
            <small class="text-muted">{{ $message->created_at->format('d/m/Y \à\s H:i') }}</small>
        </div>
        <div class="a-card__body">
            <div class="a-message-body">{{ $message->message }}</div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-primary btn-sm"><i class="fas fa-reply me-1"></i>Responder por e-mail</a>
                @if ($message->phone)<a href="tel:{{ phone_href($message->phone) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-phone me-1"></i>Ligar</a>@endif
                {!! $message->answered_at ? $action('unanswered', 'Marcar como não respondida', 'fas fa-undo') : $action('answered', 'Marcar como respondida', 'fas fa-check', 'btn-outline-success') !!}
                {!! $action('unread', 'Marcar como não lida', 'far fa-envelope') !!}
                {!! $message->archived_at ? $action('unarchive', 'Devolver à caixa de entrada', 'fas fa-inbox') : $action('archive', 'Arquivar', 'fas fa-archive') !!}
            </div>
        </div>
    </div>

    <div>
        <div class="a-card">
            <div class="a-card__head"><h2>Remetente</h2></div>
            <div class="a-card__body">
                <dl class="a-dl mb-0">
                    <dt>Nome</dt><dd>{{ $message->name }}</dd>
                    @if ($message->company)<dt>Empresa</dt><dd>{{ $message->company }}</dd>@endif
                    <dt>E-mail</dt><dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                    @if ($message->phone)<dt>Telefone</dt><dd>{{ $message->phone }}</dd>@endif
                    @if ($message->service_label)<dt>Serviço</dt><dd>{{ $message->service_label }}</dd>@endif
                    @if ($message->answered_at)<dt>Respondida</dt><dd>{{ $message->answered_at->format('d/m/Y H:i') }}</dd>@endif
                    <dt>IP</dt><dd class="small text-muted">{{ $message->ip_address }}</dd>
                </dl>
            </div>
        </div>
        <x-admin.delete :action="route('admin.messages.destroy', $message)" label="Eliminar mensagem" size="md" confirm="Eliminar definitivamente esta mensagem?" />
    </div>
</div>
@endsection
