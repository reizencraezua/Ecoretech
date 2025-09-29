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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('layout_price', 10, 2)->default(0)->after('base_price');
            $table->boolean('requires_layout')->default(false)->after('layout_price');
            $table->text('layout_description')->nullable()->after('requires_layout');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['layout_price', 'requires_layout', 'layout_description']);
        });
    }
};