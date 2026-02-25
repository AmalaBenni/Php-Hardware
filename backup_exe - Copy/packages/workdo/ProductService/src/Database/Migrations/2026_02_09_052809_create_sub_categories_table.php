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
    Schema::create('sub_categories', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('category_id');   // parent category
        $table->string('name', 100);
        $table->string('color')->nullable();
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('workspace_id')->nullable();
        $table->timestamps();

        $table->index('category_id');

        $table->foreign('category_id')
              ->references('id')
              ->on('categories')
              ->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('sub_categories');
}

 
  
};
