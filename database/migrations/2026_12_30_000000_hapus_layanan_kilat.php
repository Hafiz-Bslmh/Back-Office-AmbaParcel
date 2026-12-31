<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $kilat = DB::table('layanan')->where('jenis', 'Kilat')->value('layanan_id');

        if (! $kilat) {
            return;
        }

        // Pindahkan pengiriman yang memakai Kilat ke Reguler agar Kilat bisa dihapus
        if (Schema::hasTable('shipment')) {
            $reguler = DB::table('layanan')->where('jenis', 'Reguler')->value('layanan_id');

            if ($reguler) {
                DB::table('shipment')->where('layanan_id', $kilat)->update(['layanan_id' => $reguler]);
            }
        }

        DB::table('layanan')->where('layanan_id', $kilat)->delete();
    }

    public function down(): void
    {
        DB::table('layanan')->insertOrIgnore(['jenis' => 'Kilat', 'harga_perkg' => 25000, 'estimasi' => '1 hari']);
    }
};
