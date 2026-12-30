<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampleimages', function (Blueprint $table) {
            $table->id();
            $table->string('sampledevelopment_id')->nullable();
            $table->string('image', 256)->nullable();
            $table->string('serial', 256)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->longText('add_info_1')->nullable();
            $table->longText('add_info_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampleimages');
    }
};