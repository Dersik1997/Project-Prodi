<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->image, 'assets/img/event/event-1-1.jpg');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'pengabdian'
            ? 'Pengabdian Masyarakat (PkM)'
            : 'Agenda Akademik';
    }
}
