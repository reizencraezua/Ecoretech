<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_positions')) {
            Schema::table('job_positions', function (Blueprint $table) {
                if (Schema::hasColumn('job_positions', 'salary_range_min')) {
                    $table->dropColumn('salary_range_min');
                }
                if (Schema::hasColumn('job_positions', 'salary_range_max')) {
                    $table->dropColumn('salary_range_max');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('job_positions')) {
            Schema::table('job_positions', function (Blueprint $table) {
                if (!Schema::hasColumn('job_positions', 'salary_range_min')) {
                    $table->decimal('salary_range_min', 10, 2)->nullable();
                }
                if (!Schema::hasColumn('job_positions', 'salary_range_max')) {
                    $table->decimal('salary_range_max', 10, 2)->nullable();
                }
            });
        }
    }
};


