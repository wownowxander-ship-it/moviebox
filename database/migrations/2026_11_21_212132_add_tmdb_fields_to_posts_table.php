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
       
    Schema::table('posts', function (Blueprint $table) {
        $table->unsignedBigInteger('tmdb_id')->nullable()->unique();
        $table->string('poster_path')->nullable();
        $table->string('backdrop_path')->nullable();
        $table->string('trailer_key')->nullable();   // YouTube video id
        $table->json('cast')->nullable();
        $table->date('release_date')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            //
        });
    }
};
