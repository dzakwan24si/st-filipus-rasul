<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmatPindahAgama extends Model
{
    use HasFactory;

    protected $fillable = [
        'umat_id',
        'nama_umat',
        'alamat_atau_kontak',
        'agama_baru',
        'tanggal_pencatatan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pencatatan' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (UmatPindahAgama $record): void {
            if ($record->umat_id) {
                Umat::whereKey($record->umat_id)->update(['status_umat' => 'pindah_agama']);
            }
        });
    }

    public function umat(): BelongsTo
    {
        return $this->belongsTo(Umat::class);
    }
}
