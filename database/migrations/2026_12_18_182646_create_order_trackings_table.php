
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_trackings', function (Blueprint $table) {
            $table->id();

            $table->string('code', 100)->unique();
            $table->string('product')->nullable();
            $table->string('fabric')->nullable();
            $table->string('color')->nullable();
            $table->string('size')->nullable();

            $table->date('delivery_date')->nullable();

            $table->string('thumbnail', 256)->nullable();
            $table->string('homepage', 256)->nullable();
            $table->string('serial', 256)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('active')->default(1);
            
            // 0 = Confirmed, 1 = Cutting ... 6 = Shipped
            $table->tinyInteger('stage_index')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_trackings');
    }
};
