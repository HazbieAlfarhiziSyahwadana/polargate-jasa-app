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
        if (!Schema::hasColumn('pesanan', 'detail_pesanan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->text('detail_pesanan')->nullable()->after('paket_id');
            });
        }

        if (Schema::hasColumn('pesanan', 'brief') && Schema::hasColumn('pesanan', 'detail_pesanan')) {
            DB::statement('UPDATE pesanan SET detail_pesanan = brief WHERE detail_pesanan IS NULL');
        }

        if (Schema::hasColumn('pesanan', 'brief')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('brief');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('pesanan', 'brief')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->text('brief')->nullable()->after('paket_id');
            });
        }

        if (Schema::hasColumn('pesanan', 'detail_pesanan') && Schema::hasColumn('pesanan', 'brief')) {
            DB::statement('UPDATE pesanan SET brief = detail_pesanan WHERE brief IS NULL');
        }

        if (Schema::hasColumn('pesanan', 'detail_pesanan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('detail_pesanan');
            });
        }
    }
};
