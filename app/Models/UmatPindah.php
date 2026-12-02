<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmatPindah extends Model
{
    use HasFactory;

    protected $fillable = [
        'umat_id',
        'nama_umat',
        'alamat_pindah',
        'nomor_kontak',
        'tanggal_pindah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pindah' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (UmatPindah $record): void {
            if ($record->umat_id) {
                Umat::whereKey($record->umat_id)->update(['status_umat' => 'pindah']);
            }
        });
    }

    public function umat(): BelongsTo
    {
        return $this->belongsTo(Umat::class);
    }
}
