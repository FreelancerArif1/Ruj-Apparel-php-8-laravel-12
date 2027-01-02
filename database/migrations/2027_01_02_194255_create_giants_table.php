
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giants', function (Blueprint $table) {
            $table->id();

            $table->string('image', 256)->nullable();
            $table->string('title')->nullable();
            $table->string('link')->nullable();

            // Extra information columns (No form inputs)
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
        Schema::dropIfExists('giants');
    }
};
