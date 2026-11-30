<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instagram_posts', function (Blueprint $table) {
            $table->id();
            $table->string('shortcode')->unique();
            $table->string('url');
            $table->string('typename');
            $table->text('caption')->nullable();
            $table->string('image_path');
            $table->boolean('is_video')->default(false);
            $table->unsignedInteger('likes')->default(0);
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instagram_posts');
    }
};
