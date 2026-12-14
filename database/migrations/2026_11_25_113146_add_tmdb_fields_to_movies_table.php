<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
   public function up(): void
{
    Schema::table('movies', function (Blueprint $table) {
        $table->unsignedBigInteger('tmdb_id')->nullable()->unique()->after('id');
        $table->string('trailer_key')->nullable();
        $table->json('cast')->nullable();
    });
}

public function down(): void
{
    Schema::table('movies', function (Blueprint $table) {
        $table->dropColumn(['tmdb_id', 'trailer_key', 'cast']);
    });
}
};
