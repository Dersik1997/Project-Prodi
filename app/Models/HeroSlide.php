<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getBackgroundUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->background_image, 'assets/img/hero/ummi-campus.jpg');
    }
}
