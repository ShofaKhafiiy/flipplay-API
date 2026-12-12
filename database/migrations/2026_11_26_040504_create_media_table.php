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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['Anime', 'Manga', 'Drama', 'Light Novel']);
            $table->string('format')->default('TV'); // TV, Movie, Manga, Novel, dll.
            $table->string('genre');
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedTinyInteger('average_score')->nullable();
            $table->unsignedInteger('episodes')->nullable();
            $table->unsignedInteger('chapters')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('site_url')->nullable();
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
