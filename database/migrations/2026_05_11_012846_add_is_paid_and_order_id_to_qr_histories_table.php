<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_histories', function (Blueprint $table) {

            // cek dulu supaya tidak error kalau sudah ada
            if (!Schema::hasColumn('qr_histories', 'is_paid')) {
                $table->boolean('is_paid')->default(false)->after('qr_data');
            }

            if (!Schema::hasColumn('qr_histories', 'order_id')) {
                $table->string('order_id')->nullable()->after('is_paid');
            }

        });
    }

    public function down(): void
    {
        Schema::table('qr_histories', function (Blueprint $table) {

            if (Schema::hasColumn('qr_histories', 'is_paid')) {
                $table->dropColumn('is_paid');
            }

            if (Schema::hasColumn('qr_histories', 'order_id')) {
                $table->dropColumn('order_id');
            }

        });
    }
};