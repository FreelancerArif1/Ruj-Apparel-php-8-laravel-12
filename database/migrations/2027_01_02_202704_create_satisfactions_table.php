<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('satisfactions', function (Blueprint $table) {
            $table->id();

            $table->longText('title')->nullable();
            $table->longText('description')->nullable();

            $table->string('on_time_delevery_title')->nullable();
            $table->string('on_time_delevery_count')->nullable();

            $table->string('quality_acceptance_title')->nullable();
            $table->string('quality_acceptance_count')->nullable();

            $table->string('happy_partner_title')->nullable();
            $table->string('happy_partner_count')->nullable();

            $table->string('delivered_title')->nullable();
            $table->string('delivered_count')->nullable();

            // Additional information
            $table->longText('add_info_1')->nullable();
            $table->longText('add_info_2')->nullable();
            $table->longText('add_info_3')->nullable();

            $table->string('serial')->nullable();
            $table->integer('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('satisfactions');
    }
};