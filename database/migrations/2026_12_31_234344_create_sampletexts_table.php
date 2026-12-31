<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampletexts', function (Blueprint $table) {
            $table->id();

            $table->longText('main_title')->nullable();
            $table->longText('main_description')->nullable();

            $table->string('turnaround_time_title')->nullable();
            $table->string('turnaround_time_icon')->nullable();
            $table->string('turnaround_time_count')->nullable();
            $table->string('turnaround_time_description')->nullable();

            $table->string('first_sample_title')->nullable();
            $table->string('first_sample_icon')->nullable();
            $table->string('first_sample_count')->nullable();
            $table->string('first_sample_description')->nullable();

            $table->string('fast_turnaround_title')->nullable();
            $table->string('fast_turnaround_icon')->nullable();
            $table->string('fast_turnaround_description')->nullable();

            $table->string('quality_assured_title')->nullable();
            $table->string('quality_assured_icon')->nullable();
            $table->string('quality_assured_description')->nullable();

            $table->string('production_ready_title')->nullable();
            $table->string('production_ready_icon')->nullable();
            $table->string('production_ready_description')->nullable();

            $table->string('sample_procces_1')->nullable();
            $table->string('sample_procces_2')->nullable();
            $table->string('sample_procces_3')->nullable();
            $table->string('sample_procces_4')->nullable();
            $table->string('sample_procces_5')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampletexts');
    }
};