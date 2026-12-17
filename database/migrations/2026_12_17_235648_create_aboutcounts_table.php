<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aboutcount', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('count')->nullable();
            $table->string('suffix')->nullable();
            $table->string('image', 256)->nullable();
            $table->string('serial', 256)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aboutcount');
    }
};