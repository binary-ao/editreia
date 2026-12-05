@extends('admin.layouts.app')

@section('title', 'Painel')

@section('actions')
    @can('manage-content')
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo projecto</a>
    @endcan
@endsection

@section('content')
<div class="row g-3 mb-3">
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.projects.index') }}" class="a-card a-stat text-reset">
            <span class="a-stat__icon"><i class="fas fa-building"></i></span>
            <div>
                <div class="a-stat__value">{{ $stats['projects'] }}</div>
                <div class="a-stat__label">Projectos</div>
                <div class="a-stat__sub">{{ $stats['projects_published'] }} publicados · {{ $stats['projects_draft'] }} rascunhos</div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.services.index') }}" class="a-card a-stat text-reset">
            <span class="a-stat__icon is-blue"><i class="fas fa-hard-hat"></i></span>
            <div>
                <div class="a-stat__value">{{ $stats['services'] }}</div>
                <div class="a-stat__label">Serviços</div>
                <div class="a-stat__sub">{{ $stats['services_published'] }} publicados</div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6">
        @if ($canMessages)
            <a href="{{ route('admin.messages.index', ['caixa' => 'nao-lidas']) }}" class="a-card a-stat text-reset">
        @else
            <div class="a-card a-stat">
        @endif
            <span class="a-stat__icon is-yellow"><i class="fas fa-inbox"></i></span>
            <div>
                <div class="a-stat__value">{{ $stats['messages_unread'] }}</div>
                <div class="a-stat__label">Mensagens não lidas</div>
                <div class="a-stat__sub">{{ $stats['messages'] }} mensagens no total</div>
            </div>
        @if ($canMessages)</a>@else</div>@endif
    </div>
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.media.index', ['estado' => 'ilustrativa']) }}" class="a-card a-stat text-reset">
            <span class="a-stat__icon is-red"><i class="far fa-image"></i></span>
            <div>
                <div class="a-stat__value">{{ $stats['placeholders'] }}</div>
                <div class="a-stat__label">Imagens ilustrativas</div>
                <div class="a-stat__sub">a substituir por fotografias reais</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        @if ($canMessages)
            <div class="a-card">
                <div class="a-card__head">
                    <h2>Mensagens recentes</h2>
                    <a href="{{ route('admin.messages.index') }}" class="small">Ver todas</a>
                </div>
                @if ($recentMessages->isEmpty())
                    <div class="a-empty"><i class="far fa-envelope-open"></i>Ainda não foram recebidas mensagens.</div>
                @else
                    <div class="table-responsive">
                        <table class="table a-table">
                            <tbody>
                            @foreach ($recentMessages as $message)
                                <tr class="{{ $message->read_at ? '' : 'a-unread' }}">
                                    <td><a href="{{ route('admin.messages.show', $message) }}" class="a-title">{{ $message->name }}</a><br><small class="text-muted">{{ \Illuminate\Support\Str::limit($message->subject, 60) }}</small></td>
                                    <td><span class="a-badge a-badge--info">{{ $message->type->label() }}</span></td>
                                    <td class="text-end text-muted small text-nowrap">{{ $message->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        <div class="a-card">
            <div class="a-card__head"><h2>Conteúdos actualizados recentemente</h2></div>
            @if ($recent->isEmpty())
                <div class="a-empty"><i class="far fa-file"></i>Sem conteúdos.</div>
            @else
                <div class="table-responsive">
                    <table class="table a-table">
                        <thead><tr><th>Conteúdo</th><th>Tipo</th><th>Estado</th><th class="text-end">Actualizado</th></tr></thead>
                        <tbody>
                        @foreach ($recent as $row)
                            <tr>
                                <td><a href="{{ $row['url'] }}" class="a-title">{{ \Illuminate\Support\Str::limit($row['title'], 60) }}</a></td>
                                <td class="text-muted">{{ $row['type'] }}</td>
                                <td>{{ $row['status'] }}</td>
                                <td class="text-end text-muted small text-nowrap">{{ $row['updated_at']->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-5">
        <div class="a-card">
            <div class="a-card__head"><h2>Actividade recente</h2></div>
            <div class="a-card__body py-1">
                @if ($activity->isEmpty())
                    <div class="a-empty"><i class="fas fa-history"></i>Sem actividade registada.</div>
                @else
                    <ul class="a-activity">
                        @foreach ($activity as $log)
                            <li>
                                <i class="fas {{ $log->icon() }}" aria-hidden="true"></i>
                                <div>{{ $log->description }}<small>{{ $log->user?->name ?? 'Sistema' }} · {{ $log->created_at->diffForHumans() }}</small></div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="a-card">
            <div class="a-card__head"><h2>Resumo do website</h2></div>
            <div class="a-card__body">
                <dl class="row mb-0 a-dl">
                    <dt class="col-7">Notícias publicadas</dt><dd class="col-5 text-end">{{ $stats['news_published'] }} / {{ $stats['news'] }}</dd>
                    <dt class="col-7">Imagens na galeria</dt><dd class="col-5 text-end">{{ $stats['gallery'] }}</dd>
                    <dt class="col-7">Clientes e parceiros</dt><dd class="col-5 text-end">{{ $stats['organizations'] }}</dd>
                    <dt class="col-7">Envio de e-mail</dt>
                    <dd class="col-5 text-end">
                        @if (config('mail.default') === 'log')
                            <span class="a-badge a-badge--placeholder">Não configurado</span>
                        @else
                            <span class="a-badge a-badge--published">{{ strtoupper(config('mail.default')) }}</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
