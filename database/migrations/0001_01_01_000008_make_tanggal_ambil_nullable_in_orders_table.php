<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'tanggal_ambil')) {
                DB::statement('ALTER TABLE `orders` MODIFY `tanggal_ambil` DATE NULL');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'tanggal_ambil')) {
                DB::statement('ALTER TABLE `orders` MODIFY `tanggal_ambil` DATE NOT NULL');
            }
        });
    }
};
