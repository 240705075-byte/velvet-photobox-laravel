<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('frame_template_id')->constrained('frame_templates')->onDelete('cascade');
            $table->foreignId('sticker_id')->nullable()->constrained('stickers')->onDelete('set null');
            $table->string('title')->default('My Photobox Memory');
            $table->string('caption_text')->nullable();
            $table->string('filter_used')->default('normal');
            $table->string('final_image_path');
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_sessions');
    }
};