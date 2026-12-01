<?php

namespace App\Models;

use App\Enums\MessageType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'type', 'name', 'company', 'email', 'phone', 'subject', 'service_id', 'service_label',
        'message', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'type' => MessageType::class,
            'read_at' => 'datetime',
            'answered_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at')->whereNull('archived_at');
    }

    public function scopeInbox(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    /** Estado principal mostrado no painel. */
    public function statusLabel(): string
    {
        return match (true) {
            $this->archived_at !== null => 'Arquivada',
            $this->answered_at !== null => 'Respondida',
            $this->read_at !== null => 'Lida',
            default => 'Nova',
        };
    }

    public function statusColor(): string
    {
        return match ($this->statusLabel()) {
            'Nova' => 'primary',
            'Respondida' => 'success',
            'Arquivada' => 'secondary',
            default => 'light',
        };
    }
}
