<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('badge')->nullable();
            $table->string('image_path');
            $table->string('unit_type')->default('sqm');
            $table->unsignedBigInteger('price_retail');
            $table->unsignedBigInteger('price_reseller');
            $table->unsignedInteger('min_reseller_qty')->default(3);
            $table->string('thickness');
            $table->string('material');
            $table->string('origin');
            $table->string('stock_status')->default('Tersedia');
            $table->text('description');
            $table->json('standard_sizes_json')->nullable();
            $table->json('advisor_tags_json')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
