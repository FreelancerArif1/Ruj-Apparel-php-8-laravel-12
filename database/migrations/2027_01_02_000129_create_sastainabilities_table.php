<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sastainabilities', function (Blueprint $table) {
            $table->id();

            $table->longText('main_title')->nullable();
            $table->longText('main_description')->nullable();

            $table->string('slug')->unique()->nullable();

            $table->string('background_image')->nullable();

            $table->string('video_title')->nullable();
            $table->string('video')->nullable();
            $table->string('video_image')->nullable();

            $table->string('box_1_title')->nullable();
            $table->string('box_1_icon')->nullable();
            $table->string('box_1_description')->nullable();

            $table->string('box_2_title')->nullable();
            $table->string('box_2_icon')->nullable();
            $table->string('box_2_description')->nullable();

            $table->string('box_3_title')->nullable();
            $table->string('box_3_icon')->nullable();
            $table->string('box_3_description')->nullable();

            $table->string('box_4_title')->nullable();
            $table->string('box_4_icon')->nullable();
            $table->string('box_4_description')->nullable();

            $table->string('box_bellow_title_1')->nullable();
            $table->string('box_bellow_title_2')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sastainabilities');
    }
};