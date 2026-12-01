<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

/**
 * Registo das acções feitas no CMS (mostrado no dashboard).
 */
class ActivityLogger
{
    public static function log(string $action, string $description, ?Model $subject = null): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'description' => Str::limit($description, 250),
            'ip_address' => Request::ip(),
        ]);
    }
}
