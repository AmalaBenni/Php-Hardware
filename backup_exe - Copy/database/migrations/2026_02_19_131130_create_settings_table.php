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
       Schema::create('settings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('created_by')->default(0);
    $table->integer('workspace')->default(0);
    $table->string('key');
    $table->text('value')->nullable();
    $table->timestamps();

    $table->index(['created_by', 'workspace']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
