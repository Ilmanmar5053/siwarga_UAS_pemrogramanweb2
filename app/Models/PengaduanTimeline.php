<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanTimeline extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_timeline';

    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'status',
        'catatan',
    ];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function aktor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function statusLabel(): string
    {
        return Pengaduan::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }
}
