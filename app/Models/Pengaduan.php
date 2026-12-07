<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    public const KATEGORI_OPTIONS = [
        'Infrastruktur & Jalan',
        'Kebersihan & Sampah',
        'Keamanan & Ketertiban',
        'Penerangan Jalan',
        'Saluran Air & Drainase',
        'Administrasi Warga',
        'Lainnya',
    ];

    public const STATUS_LABELS = [
        self::STATUS_DIAJUKAN => 'Diajukan',
        self::STATUS_DIPROSES => 'Diproses RT',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    protected $fillable = [
        'user_id',
        'kode_tiket',
        'judul',
        'kategori',
        'lokasi_kejadian',
        'isi_laporan',
        'foto_bukti',
        'status',
    ];

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(PengaduanTimeline::class)->orderBy('created_at', 'asc')->orderBy('id', 'asc');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'bg-yellow-100 text-yellow-800',
            self::STATUS_DIPROSES => 'bg-blue-100 text-blue-800',
            self::STATUS_SELESAI => 'bg-green-100 text-green-800',
            self::STATUS_DITOLAK => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public static function generateKodeTiket(): string
    {
        $prefix = 'ADU-' . now()->format('Ym') . '-';
        $last = self::where('kode_tiket', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_tiket');

        $nextNumber = 1;
        if ($last) {
            $parts = explode('-', $last);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
