<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'courses_taught' => 'array',
            'is_structural' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'publications_count' => 'integer',
            'research_count' => 'integer',
            'abdimas_count' => 'integer',
        ];
    }

    public function curriculums(): HasMany
    {
        return $this->hasMany(Curriculum::class);
    }

    public function researches(): HasMany
    {
        return $this->hasMany(Research::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->photo, 'assets/img/mentor/3-1.png');
    }

    public function getDisplayPositionAttribute(): string
    {
        if ($this->structural_position) {
            return $this->structural_position;
        }

        return $this->functional_position ?: ($this->expertise ?: 'Dosen Tetap Teknik Informatika');
    }
}
