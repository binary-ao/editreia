<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $box = $request->query('caixa', 'entrada');
        $term = trim((string) $request->query('q'));

        $messages = ContactMessage::query()
            ->when($box === 'arquivo', fn ($q) => $q->whereNotNull('archived_at'), fn ($q) => $q->whereNull('archived_at'))
            ->when($box === 'nao-lidas', fn ($q) => $q->whereNull('read_at'))
            ->when($box === 'respondidas', fn ($q) => $q->whereNotNull('answered_at'))
            ->when(MessageType::tryFrom((string) $request->query('tipo')), fn ($q, $type) => $q->where('type', $type->value))
            ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('email', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('company', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('subject', 'like', '%'.addcslashes($term, '%_').'%')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'box' => $box,
            'filters' => $request->only(['q', 'tipo']),
            'counts' => [
                'entrada' => ContactMessage::whereNull('archived_at')->count(),
                'nao-lidas' => ContactMessage::unread()->count(),
                'respondidas' => ContactMessage::whereNull('archived_at')->whereNotNull('answered_at')->count(),
                'arquivo' => ContactMessage::whereNotNull('archived_at')->count(),
            ],
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->read_at) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', ['message' => $message->load('service')]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:read,unread,answered,unanswered,archive,unarchive']])['action'];

        $changes = match ($action) {
            'read' => ['read_at' => now()],
            'unread' => ['read_at' => null],
            'answered' => ['answered_at' => now(), 'read_at' => $message->read_at ?? now()],
            'unanswered' => ['answered_at' => null],
            'archive' => ['archived_at' => now(), 'read_at' => $message->read_at ?? now()],
            'unarchive' => ['archived_at' => null],
        };
        $message->forceFill($changes)->save();

        $labels = [
            'read' => 'marcada como lida', 'unread' => 'marcada como não lida', 'answered' => 'marcada como respondida',
            'unanswered' => 'marcada como não respondida', 'archive' => 'arquivada', 'unarchive' => 'devolvida à caixa de entrada',
        ];
        ActivityLogger::log('updated', "Mensagem de {$message->name} {$labels[$action]}", $message);

        $redirect = in_array($action, ['unread', 'archive'], true)
            ? redirect()->route('admin.messages.index')
            : redirect()->route('admin.messages.show', $message);

        return $redirect->with('success', 'Mensagem '.$labels[$action].'.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        ActivityLogger::log('deleted', "Eliminou a mensagem de {$message->name}");

        return redirect()->route('admin.messages.index')->with('success', 'Mensagem eliminada definitivamente.');
    }
}
