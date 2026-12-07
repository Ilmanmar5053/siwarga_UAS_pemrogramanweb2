<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaKeluarga extends Model
{
    use HasFactory;

    protected $table = 'anggota_keluarga';

    public const HUBUNGAN_OPTIONS = [
        'Istri',
        'Suami',
        'Anak',
        'Orang Tua',
        'Famili Lain',
    ];

    protected $fillable = [
        'user_id',
        'nik',
        'nama_lengkap',
        'hubungan_keluarga',
        'jenis_kelamin',
        'tanggal_lahir',
        'pekerjaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function kepalaKeluarga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
