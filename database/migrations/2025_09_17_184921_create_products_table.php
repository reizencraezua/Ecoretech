<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');
            $table->string('item_number')->nullable();
            $table->string('product_name');
            $table->decimal('base_price', 10, 2);
            $table->decimal('layout_price', 10, 2)->default(0);
            $table->text('product_description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories', 'category_id')->onDelete('set null');
            $table->foreignId('size_id')->nullable()->constrained('sizes', 'size_id')->onDelete('set null');
            $table->foreignId('unit_id')->nullable()->constrained('units', 'unit_id')->onDelete('set null');
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('discount_type')->default('percentage');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};

