<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class TuitionPackage extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'scholarships' => 'array',
            'additional_costs' => 'array',
            'payment_options' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->image, 'assets/img/normal/price-img1.jpg');
    }
}
