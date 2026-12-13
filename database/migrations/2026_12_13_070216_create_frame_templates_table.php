<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frame_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('strip_count', ['4', '6', '8']);
            $table->enum('layout_type', ['1x4', '2x2', '2x3', '2x4']);
            $table->enum('category', ['Polos Elegan', 'Luxury Maroon', 'Lucu & Cute']);
            $table->string('bg_color')->default('#4A0404');
            $table->string('border_color')->default('#D4AF37');
            $table->string('frame_overlay_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frame_templates');
    }
};