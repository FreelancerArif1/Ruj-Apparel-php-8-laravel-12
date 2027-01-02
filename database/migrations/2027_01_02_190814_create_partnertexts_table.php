
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partnertexts', function (Blueprint $table) {
            $table->id();

            $table->longText('main_title')->nullable();
            $table->text('main_description')->nullable();

            $table->string('box_1_title')->nullable();
            $table->string('box_1_icon')->nullable();
            $table->string('box_1_description')->nullable();

            $table->string('box_2_title')->nullable();
            $table->string('box_2_icon')->nullable();
            $table->string('box_2_description')->nullable();

            $table->string('box_3_title')->nullable();
            $table->string('box_3_icon')->nullable();
            $table->string('box_3_description')->nullable();

            $table->string('left_bottom_title')->nullable();
            $table->string('left_bottom_description')->nullable();

            $table->string('right_bottom_title')->nullable();
            $table->string('right_bottom_description')->nullable();

            $table->string('certifications_word')->nullable();

            // Extra information columns (No input fields)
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
        Schema::dropIfExists('partnertexts');
    }
};
