<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $module, string $description, ?string $subjectTitle = null): self
    {
        if (app()->bound('request') && request()->hasSession()) {
            request()->session()->flash('activity_feedback', [
                'action' => $action,
                'module' => $module,
                'subject' => $subjectTitle,
            ]);
        }

        return static::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => $module,
            'subject_title' => $subjectTitle,
            'description' => $description,
            'ip_address' => request()?->ip(),
        ]);
    }
}
