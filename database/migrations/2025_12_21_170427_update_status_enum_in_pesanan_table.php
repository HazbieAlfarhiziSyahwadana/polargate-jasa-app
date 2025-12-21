<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $statuses = [
            'Pesanan Dibuat',
            'Menunggu Pembayaran DP',
            'DP Dibayar - Menunggu Verifikasi',
            'Sedang Diproses',
            'Preview Siap',
            'Revisi Diminta',
            'Revisi Diproses',
            'Revisi Preview Siap',
            'Revisi Selesai',
            'Menunggu Pelunasan',
            'Pelunasan Dibayar - Menunggu Verifikasi',
            'Menunggu File Final',
            'Selesai',
            'Dibatalkan',
        ];

        $enumList = "'" . implode("','", $statuses) . "'";

        DB::statement("
            ALTER TABLE pesanan
            MODIFY COLUMN status ENUM({$enumList})
            NOT NULL
            DEFAULT 'Menunggu Pembayaran DP'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $statuses = [
            'Menunggu Pembayaran DP',
            'DP Dibayar - Menunggu Verifikasi',
            'Sedang Diproses',
            'Preview Siap',
            'Revisi Diminta',
            'Menunggu Pelunasan',
            'Pelunasan Dibayar - Menunggu Verifikasi',
            'Selesai',
            'Dibatalkan',
        ];

        $enumList = "'" . implode("','", $statuses) . "'";

        DB::statement("
            ALTER TABLE pesanan
            MODIFY COLUMN status ENUM({$enumList})
            NOT NULL
            DEFAULT 'Menunggu Pembayaran DP'
        ");
    }
};
