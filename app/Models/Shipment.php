<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'no_resi', 'wilayah', 'nama_pengirim', 'kota_pengirim', 'nama_penerima', 'kota_penerima',
        'alamat_penerima', 'layanan', 'berat', 'ongkir', 'cod', 'nominal_cod', 'cod_terverifikasi',
        'kurir_id', 'status',
    ];

    protected $casts = ['cod' => 'boolean', 'cod_terverifikasi' => 'boolean', 'berat' => 'decimal:2'];

    public function courier(): BelongsTo { return $this->belongsTo(Courier::class, 'kurir_id'); }
    public function logs(): HasMany { return $this->hasMany(TrackingLog::class, 'paket_id')->latest(); }
}