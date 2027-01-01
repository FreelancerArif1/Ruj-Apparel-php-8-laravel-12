<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallerytexts', function (Blueprint $table) {
            $table->id();

            $table->longText('main_title')->nullable();
            $table->longText('main_description')->nullable();

            $table->string('slug')->unique()->nullable();

            $table->string('globalpresence_tile')->nullable();
            $table->string('globalpresence_icon')->nullable();
            $table->string('globalpresence_description')->nullable();

            $table->string('peoplefirst_tile')->nullable();
            $table->string('peoplefirst_icon')->nullable();
            $table->string('peoplefirst_description')->nullable();

            $table->string('inspiredspaces_tile')->nullable();
            $table->string('inspiredspaces_icon')->nullable();
            $table->string('inspiredspaces_description')->nullable();

            $table->string('globaloffices_tile')->nullable();
            $table->string('globaloffices_icon')->nullable();
            $table->string('globaloffices_description')->nullable();

            $table->string('teammembers_tile')->nullable();
            $table->string('teammembers_icon')->nullable();
            $table->string('teammembers_description')->nullable();

            $table->string('showrooms_tile')->nullable();
            $table->string('showrooms_icon')->nullable();
            $table->string('showrooms_description')->nullable();

            $table->string('purpose_tile')->nullable();
            $table->string('purpose_icon')->nullable();
            $table->string('purpose_description')->nullable();

            $table->integer('serial')->default(0);
            $table->integer('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallerytexts');
    }
};