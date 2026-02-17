<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->integer('status')->default(1);
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();
            $table->text('welcome_message')->nullable();
            $table->text('goodbye_message')->nullable();
            $table->text('observation')->nullable();

            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('level_id')->constrained('levels');
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('price_id')->constrained('prices');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
