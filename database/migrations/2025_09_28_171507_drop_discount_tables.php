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
        Schema::dropIfExists('discount_rules');
        Schema::dropIfExists('discount_settings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate discount_rules table
        Schema::create('discount_rules', function (Blueprint $table) {
            $table->id('rule_id');
            $table->string('rule_name');
            $table->text('description')->nullable();
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('minimum_amount', 10, 2)->nullable();
            $table->decimal('maximum_discount', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Recreate discount_settings table
        Schema::create('discount_settings', function (Blueprint $table) {
            $table->id('setting_id');
            $table->string('setting_name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }
};