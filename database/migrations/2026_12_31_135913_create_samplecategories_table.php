<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('samplecategories', function (Blueprint $table) {

            $table->id();

            $table->string('title')->nullable();

            $table->string('slug')->nullable();

            $table->longText('short_description')->nullable();

            $table->string('image', 256)->nullable();

            $table->string('serial', 256)->nullable();

            $table->tinyInteger('status')->default(1);

            $table->longText('add_info_1')->nullable();

            $table->longText('add_info_2')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->timestamp('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('samplecategories');
    }
};