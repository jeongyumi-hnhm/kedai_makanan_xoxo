<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 30)->default('cash')->after('total_price');
            }
            if (!Schema::hasColumn('orders', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('payment_method');
            }
        });

        // Pastikan kolom status pada orders & payment_method pada payments mendukung seluruh nilai aplikasi
        $driver = DB::getDriverName();
        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_status_check');
            DB::statement('ALTER TABLE payments DROP CONSTRAINT IF EXISTS payments_payment_method_check');
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 30)->default('menunggu_pembayaran')->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_method', 30)->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter(['payment_method', 'payment_proof'], fn ($c) => Schema::hasColumn('orders', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
