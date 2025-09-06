<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    if (!Schema::hasTable('cart_items')) {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->decimal('product_price', 10, 2);
            $table->string('image_url')->nullable();
            $table->integer('stock')->default(0);
            $table->string('category')->nullable();
            $table->text('product_description')->nullable();
            $table->timestamps();
        });
    }
}


    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
