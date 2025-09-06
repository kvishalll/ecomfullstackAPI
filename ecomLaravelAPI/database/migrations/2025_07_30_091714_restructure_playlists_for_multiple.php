<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::dropIfExists('playlists');

    Schema::create('playlists', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('playlist_name');
    $table->timestamps();
});

    Schema::create('playlist_songs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('playlist_id')->constrained('playlists')->onDelete('cascade');
    $table->foreignId('upload_id')->constrained('uploads')->onDelete('cascade');
    $table->timestamps();
    $table->unique(['playlist_id', 'upload_id']);
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('playlists', function (Blueprint $table) {
            //
        });
    }
};
