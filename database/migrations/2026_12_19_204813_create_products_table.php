
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // Category
            $table->unsignedBigInteger('category_id')->nullable();

            // Basic Information
            $table->string('title')->nullable();
            $table->string('slug')->unique();

            $table->longText('description')->nullable();

            // Images and Video
            $table->string('image', 256)->nullable();
            $table->string('banner', 256)->nullable();
            $table->string('video', 256)->nullable();

            // Serial and Status
            $table->string('serial', 256)->nullable();
            $table->tinyInteger('status')->default(1);

            // Additional Information
            $table->longText('additional_info_1')->nullable();
            $table->longText('additional_info_2')->nullable();

            // Timestamps
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate();

            // Foreign Key
            $table->foreign('category_id')
                ->references('id')
                ->on('productcategories')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
