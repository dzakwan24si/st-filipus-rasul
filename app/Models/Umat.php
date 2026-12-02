<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Umat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kartu_keluarga_id',
        'nama',
        'hubungan_keluarga',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'kategori_usia',
        'status_baptis',
        'sudah_krisma',
        'status_pernikahan',
        'status_umat',
        'is_domisili_luar_kota',
        'keterangan_luar_kota',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'sudah_krisma' => 'boolean',
            'is_domisili_luar_kota' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Umat $umat): void {
            if (empty($umat->kategori_usia) && $umat->tanggal_lahir) {
                $age = Carbon::parse($umat->tanggal_lahir)->age;
                if ($age < 18) {
                    $umat->kategori_usia = 'anak';
                } elseif ($age >= 60) {
                    $umat->kategori_usia = 'lansia';
                } else {
                    $umat->kategori_usia = 'dewasa';
                }
            }
        });
    }

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class);
    }
}
