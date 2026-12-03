<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun',
        'bidang',
        'nama_program',
        'jadwal_pelaksanaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'penanggung_jawab',
        'sasaran_lokasi',
        'estimasi_anggaran',
        'status',
        'keterangan',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'estimasi_anggaran' => 'integer',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public static function bidangOptions(): array
    {
        return [
            'Liturgi & Peribadatan',
            'Pewartaan & Katekese',
            'Persekutuan & Paguyuban',
            'Diakonia / Sosial & Karitatif',
            'Administrasi & Pendataan Umat',
            'Keuangan & Sarana Prasarana',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'direncanakan' => 'Direncanakan',
            'berjalan' => 'Berjalan',
            'selesai' => 'Selesai',
            'ditunda' => 'Ditunda',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? ucfirst((string) $this->status);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
