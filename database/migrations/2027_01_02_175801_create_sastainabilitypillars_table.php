
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sastainabilitypillars', function (Blueprint $table) {

            $table->id();

            $table->string('title')->nullable();
            $table->string('icon')->nullable();

            $table->longText('first_description')->nullable();
            $table->longText('second_description')->nullable();

            // Additional information (no form inputs)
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
        Schema::dropIfExists('sastainabilitypillars');
    }
};
