<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('nama_film', 255);
            $table->string('director', 255);
            $table->enum('usia', ['SU', '13+', '17+', '21+']); 
            $table->enum('genre', ['comedy', 'romance', 'action', 'thriller', 'horror', 'sci-fi']);
            $table->enum('duration', ['60min', '60-90', '90-120', '120+']);
            $table->enum('movie_or_series', ['Movie', 'Series']);
            $table->text('sinopsis');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('films');
    }
};