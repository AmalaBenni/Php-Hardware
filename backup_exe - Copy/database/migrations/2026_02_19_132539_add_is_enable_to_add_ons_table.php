<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('add_ons', function (Blueprint $table) {
            if (!Schema::hasColumn('add_ons', 'is_enable')) {
                $table->boolean('is_enable')->default(0)->after('module');
            }
        });
    }

    public function down(): void
    {
        Schema::table('add_ons', function (Blueprint $table) {
            if (Schema::hasColumn('add_ons', 'is_enable')) {
                $table->dropColumn('is_enable');
            }
        });
    }
};
