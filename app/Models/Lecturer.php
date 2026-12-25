<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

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

        return $this->employment_status ?: 'Dosen Tetap';
    }

    public static function sortByHierarchy(Collection $lecturers): Collection
    {
        return $lecturers
            ->sortBy(fn (self $l) => sprintf(
                '%d-%d-%s',
                $l->structuralRank(),
                $l->functionalRank(),
                $l->sortableName()
            ))
            ->values();
    }

    public function structuralRank(): int
    {
        $pos = strtolower(trim((string) $this->structural_position));
        if ($pos === '' || str_contains($pos, 'laboran')) {
            return 5;
        }
        if (str_contains($pos, 'ketua prodi') || str_contains($pos, 'kaprodi')) {
            return 1;
        }
        if (str_contains($pos, 'sekretaris prodi') || str_contains($pos, 'sekprodi')) {
            return 2;
        }
        if (str_contains($pos, 'unit mutu')) {
            return 3;
        }

        return 4;
    }

    public function functionalRank(): int
    {
        $jafung = strtolower(trim((string) $this->functional_position));
        $status = strtolower(trim((string) $this->employment_status));
        $struct = strtolower(trim((string) $this->structural_position));

        if (str_contains($jafung, 'profesor') || str_contains($jafung, 'guru besar')) {
            return 1;
        }
        if (str_contains($jafung, 'lektor kepala')) {
            return 2;
        }
        if (str_contains($jafung, 'lektor')) {
            return 3;
        }
        if (str_contains($jafung, 'asisten ahli')) {
            return 4;
        }
        if (str_contains($jafung, 'laboran') || str_contains($status, 'laboran') || str_contains($struct, 'laboran')) {
            return 6;
        }

        return 5;
    }

    public function sortableName(): string
    {
        $name = trim((string) $this->name);
        $stripped = preg_replace('/^(?:(?:prof|dr|drs|dra|ir|h|hj|kh|ns|apt)\.?\s+)+/iu', '', $name) ?? $name;

        return strtolower(trim($stripped));
    }
}
