
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampledevelopments', function (Blueprint $table) {
            $table->id();

            $table->string('title')->nullable();
            $table->longText('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->string('banner', 256)->nullable();
            $table->string('image', 256)->nullable();

            $table->string('serial', 256)->nullable();
            $table->tinyInteger('status')->default(1);

            // Additional database fields (not included in forms)
            $table->longText('add_info_1')->nullable();
            $table->longText('add_info_2')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampledevelopments');
    }
};
