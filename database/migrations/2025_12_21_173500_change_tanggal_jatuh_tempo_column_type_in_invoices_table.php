<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE invoices
            MODIFY COLUMN tanggal_jatuh_tempo DATETIME NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE invoices
            MODIFY COLUMN tanggal_jatuh_tempo DATE NOT NULL
        ");
    }
};
