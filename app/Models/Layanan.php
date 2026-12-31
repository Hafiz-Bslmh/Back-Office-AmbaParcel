<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'layanan_id';

    public $timestamps = false;

    protected $fillable = ['jenis', 'harga_perkg', 'estimasi'];
}
