<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'career_prospects' => 'array',
            'learning_outcomes' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'credits' => 'integer',
            'quota' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function curriculums(): HasMany
    {
        return $this->hasMany(Curriculum::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->image, 'assets/img/academic/academic1-1.jpg');
    }

    public function getBannerUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->banner_image ?: $this->image, 'assets/img/program/program_inner_1.jpg');
    }
}
