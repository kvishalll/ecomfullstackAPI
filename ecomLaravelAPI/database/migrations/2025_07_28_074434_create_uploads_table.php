<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('uploads')) {
            Schema::create('uploads', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('music_file');
                $table->string('music_thumbnail')->nullable();
                $table->timestamps(); // adds created_at and updated_at
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};