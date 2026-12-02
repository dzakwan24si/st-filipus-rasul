<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmatMeninggal extends Model
{
    use HasFactory;

    protected $fillable = [
        'umat_id',
        'nama_umat',
        'tempat_lahir',
        'tanggal_lahir',
        'tempat_meninggal',
        'tanggal_meninggal',
        'tempat_pemakaman',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_meninggal' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (UmatMeninggal $record): void {
            if ($record->umat_id) {
                Umat::whereKey($record->umat_id)->update(['status_umat' => 'meninggal']);
            }
        });
    }

    public function umat(): BelongsTo
    {
        return $this->belongsTo(Umat::class);
    }
}
