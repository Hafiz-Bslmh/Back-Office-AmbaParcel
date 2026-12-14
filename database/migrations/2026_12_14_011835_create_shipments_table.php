<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi')->unique();
            $table->string('wilayah');
            $table->string('nama_pengirim');
            $table->string('kota_pengirim');
            $table->string('nama_penerima');
            $table->string('kota_penerima');
            $table->text('alamat_penerima');
            $table->string('layanan');
            $table->decimal('berat', 8, 2);
            $table->unsignedBigInteger('ongkir')->default(0);
            $table->boolean('cod')->default(false);
            $table->unsignedBigInteger('nominal_cod')->default(0);
            $table->boolean('cod_terverifikasi')->default(false);
            $table->foreignId('kurir_id')->nullable()->constrained('kurir')->nullOnDelete();
            $table->string('status')->default('SEDANG_DIKIRIM');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('paket'); }
};