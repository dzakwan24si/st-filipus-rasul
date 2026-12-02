<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_urut',
        'nama_kepala_keluarga',
        'status_kk_biduk',
        'nomor_kk_biduk',
        'nomor_kontak',
        'alamat',
        'status_keaktifan',
        'keterangan',
    ];

    public function umats(): HasMany
    {
        return $this->hasMany(Umat::class);
    }
}
