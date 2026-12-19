<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productcategories', function (Blueprint $table) {

            $table->id();

            // Nested Category Relationship
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('productcategories')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('short_description')->nullable();

            $table->string('image', 256)->nullable();

            // Additional Information
            $table->longText('add_info_1')->nullable();
            $table->longText('add_info_2')->nullable();
            $table->longText('description')->nullable();

            $table->boolean('have_product')->default(0);

            $table->string('video', 256)->nullable();

            $table->string('serial', 256)->nullable();

            $table->tinyInteger('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productcategories');
    }
};