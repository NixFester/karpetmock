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
            $table->string('invoice_number')->unique();
            $table->string('order_source')->default('storefront');
            $table->string('buyer_type')->default('retail');
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('customer_city')->nullable();
            $table->text('customer_address')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('addons_total')->default(0);
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('dp_amount')->default(0);
            $table->string('status')->default('Baru');
            $table->string('payment_status')->default('Belum Bayar');
            $table->text('notes')->nullable();
            $table->timestamp('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
