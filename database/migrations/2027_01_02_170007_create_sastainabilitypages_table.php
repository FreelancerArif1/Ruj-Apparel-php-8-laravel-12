
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sastainabilitypages', function (Blueprint $table) {
            $table->id();

            $table->longText('main_title')->nullable();
            $table->longText('main_description')->nullable();
            $table->string('background_image', 256)->nullable();

            $table->string('counting_box_1_title')->nullable();
            $table->string('counting_box_1_count')->nullable();

            $table->string('counting_box_2_title')->nullable();
            $table->string('counting_box_2_count')->nullable();

            $table->string('counting_box_3_title')->nullable();
            $table->string('counting_box_3_count')->nullable();

            $table->string('counting_box_4_title')->nullable();
            $table->string('counting_box_4_count')->nullable();

            $table->string('counting_box_5_title')->nullable();
            $table->string('counting_box_5_count')->nullable();

            $table->longText('commitment_title')->nullable();
            $table->text('commitment_description')->nullable();
            $table->string('commitment_image', 256)->nullable();
            $table->string('commitment_image_title')->nullable();
            $table->string('commitment_image_icon')->nullable();
            $table->string('commitment_image_description')->nullable();

            $table->string('certifications_up_title')->nullable();
            $table->string('certifications_bottom_title')->nullable();
            $table->text('certifications_word')->nullable();

            $table->string('partner_up_title')->nullable();
            $table->longText('partner_bottom_title')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sastainabilitypages');
    }
};
