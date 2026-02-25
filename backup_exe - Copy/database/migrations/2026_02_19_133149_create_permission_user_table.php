<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permission_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('user_id');
            $table->string('user_type', 191)->default('App\\Models\\User');
            $table->timestamps();

            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
            $table->index(['user_id', 'user_type']);
            $table->unique(['permission_id', 'user_id', 'user_type'], 'permission_user_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_user');
    }
};

