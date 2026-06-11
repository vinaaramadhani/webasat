<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'id_lokasi',
        'id_jenis',
        'no_tiket',
        'no_polisi',
        'masuk',
        'keluar',
        'perjam_pertama',
        'perjam_berikutnya',
        'max_perhari',
        'total_jam',
        'total_bayar'
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_lokasi');
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'id_jenis');
    }
}
