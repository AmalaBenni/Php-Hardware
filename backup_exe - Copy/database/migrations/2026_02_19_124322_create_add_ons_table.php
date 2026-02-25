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
       Schema::create('add_ons', function (Blueprint $table) {
    $table->id();
    $table->string('module')->nullable();
    $table->string('package_name')->nullable();
    $table->tinyInteger('is_active')->default(1);
    $table->timestamps();

    $table->index('module');
    $table->index('package_name');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_ons');
    }
};
