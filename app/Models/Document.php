<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'download_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'pedoman' => 'Pedoman Akademik',
            'formulir' => 'Formulir & Dokumen Layanan',
            'akreditasi' => 'Dokumen SK & Akreditasi',
            'kurikulum' => 'Kurikulum & RPS',
            default => ucfirst((string) $this->category),
        };
    }
}
