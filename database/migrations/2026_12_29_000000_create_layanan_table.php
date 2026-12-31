<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->increments('layanan_id');
            $table->string('jenis', 50)->unique();
            $table->unsignedInteger('harga_perkg');
            $table->string('estimasi', 50);
        });

        DB::table('layanan')->insert([
            ['jenis' => 'Reguler', 'harga_perkg' => 14000, 'estimasi' => '2-4 hari'],
            ['jenis' => 'Ekonomi', 'harga_perkg' => 9000, 'estimasi' => '4-7 hari'],
            ['jenis' => 'Kargo', 'harga_perkg' => 6000, 'estimasi' => '5-10 hari'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
