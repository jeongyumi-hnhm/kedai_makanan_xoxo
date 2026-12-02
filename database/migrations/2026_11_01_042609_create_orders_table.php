<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained('tables')->onDelete('restrict');
            $table->string('invoice_number', 30)->unique();
            $table->string('customer_name', 100);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('payment_method', 30)->default('cash');
            $table->string('payment_proof')->nullable();
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};