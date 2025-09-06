<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_id')->unique();
    $table->unsignedBigInteger('user_id');
    $table->string('first_name');
    $table->string('email');
    $table->string('phone');
    $table->text('address');
    $table->unsignedBigInteger('product_id');
    $table->string('product_name');
    $table->decimal('product_price', 10, 2);
    $table->string('product_image')->nullable();
    $table->string('product_category')->nullable();
    $table->text('product_description')->nullable();
    $table->integer('quantity')->default(1);
    $table->string('payment_mode');
    $table->timestamps();
         });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

