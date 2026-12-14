<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    protected $table = 'kurir';

    protected $fillable = ['nama', 'telepon', 'wilayah', 'nomor_kendaraan', 'status'];

    public function shipments(): HasMany { return $this->hasMany(Shipment::class, 'kurir_id'); }
}