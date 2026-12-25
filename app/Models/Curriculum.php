<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Curriculum extends Model
{
    protected $table = 'curriculums';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'credits_theory' => 'integer',
            'credits_lab' => 'integer',
            'total_credits' => 'integer',
            'cpl_codes' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
