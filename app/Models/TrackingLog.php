<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingLog extends Model
{
    protected $table = 'log_pelacakan';

    protected $fillable = ['paket_id', 'status', 'lokasi', 'catatan'];

    public function shipment(): BelongsTo { return $this->belongsTo(Shipment::class, 'paket_id'); }
}