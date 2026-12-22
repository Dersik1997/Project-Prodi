<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class ProdiProfile extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'goals' => 'array',
            'established_year' => 'integer',
            'stat_students' => 'integer',
            'stat_lecturers' => 'integer',
            'stat_alumni' => 'integer',
            'stat_partners' => 'integer',
        ];
    }

    public function getKaprodiPhotoUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->kaprodi_photo, 'assets/img/chancellor/chancellor-img-home-1.jpg');
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'name' => 'Program Studi Teknik Informatika',
            'short_name' => 'Teknik Informatika UMMI',
            'faculty' => 'Fakultas Sains dan Teknologi',
            'university' => 'Universitas Muhammadiyah Sukabumi',
            'accreditation' => 'Baik Sekali',
            'address' => 'Jalan R. Syamsudin, SH No. 50 Kota Sukabumi 43113',
            'email' => 'ti@ummi.ac.id',
            'phone' => '081280408246',
            'missions' => [],
            'goals' => [],
        ]);
    }
}
