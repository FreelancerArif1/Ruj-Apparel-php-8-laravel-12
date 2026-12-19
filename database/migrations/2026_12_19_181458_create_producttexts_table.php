
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producttexts', function (Blueprint $table) {
            $table->id();

            $table->longText('home_page_title')->nullable();
            $table->longText('home_page_description')->nullable();

            $table->longText('product_page_title')->nullable();
            $table->longText('product_page_description')->nullable();

            $table->string('product_page_image', 256)->nullable();

            $table->longText('product_page_product_title')->nullable();
            $table->longText('product_page_loocking_for_title')->nullable();
            $table->longText('product_page_loocking_for_description')->nullable();

            $table->longText('add_info_1')->nullable();
            $table->longText('add_info_2')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producttexts');
    }
};
