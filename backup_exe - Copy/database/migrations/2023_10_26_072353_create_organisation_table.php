<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('organisations')) {
            Schema::create('organisations', function (Blueprint $table) {
                $table->id();

                $table->string('name');
                $table->string('slug', 191)->unique();

                $table->string('status')->default('active'); 
                // active / inactive

                $table->boolean('is_disable')->default(false);

                // superadmin who created this organisation
                $table->unsignedBigInteger('created_by')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('organisations');
    }
};
