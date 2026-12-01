<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'description', 'ip_address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function icon(): string
    {
        return match ($this->action) {
            'created' => 'fa-plus',
            'deleted' => 'fa-trash-alt',
            'published' => 'fa-globe',
            'unpublished' => 'fa-eye-slash',
            'login' => 'fa-sign-in-alt',
            'uploaded' => 'fa-upload',
            default => 'fa-pen',
        };
    }
}
