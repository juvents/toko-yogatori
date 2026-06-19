<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_type')) {
                $table->enum('delivery_type', ['pickup', 'delivery'])->default('pickup');
            }

            if (!Schema::hasColumn('orders', 'delivery_address')) {
                $table->text('delivery_address')->nullable();
            }

            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->enum('payment_method', ['BRI', 'BCA', 'MANDIRI', 'GOPAY', 'OVO', 'CASH'])->default('CASH');
            }

            if (!Schema::hasColumn('orders', 'payment_detail')) {
                $table->string('payment_detail', 255)->nullable();
            }

            if (!Schema::hasColumn('orders', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (!Schema::hasColumn('orders', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_type')) {
                $table->dropColumn('delivery_type');
            }

            if (Schema::hasColumn('orders', 'delivery_address')) {
                $table->dropColumn('delivery_address');
            }

            if (Schema::hasColumn('orders', 'payment_method')) {
                $table->dropColumn('payment_method');
            }

            if (Schema::hasColumn('orders', 'payment_detail')) {
                $table->dropColumn('payment_detail');
            }

            if (Schema::hasColumn('orders', 'created_at')) {
                $table->dropColumn('created_at');
            }

            if (Schema::hasColumn('orders', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
