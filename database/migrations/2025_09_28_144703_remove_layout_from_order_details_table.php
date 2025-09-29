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
        Schema::table('order_details', function (Blueprint $table) {
            if (Schema::hasColumn('order_details', 'has_layout')) {
                $table->dropColumn('has_layout');
            }
            if (Schema::hasColumn('order_details', 'layout_price')) {
                $table->dropColumn('layout_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->boolean('has_layout')->default(false);
            $table->decimal('layout_price', 10, 2)->default(0);
        });
    }
};
