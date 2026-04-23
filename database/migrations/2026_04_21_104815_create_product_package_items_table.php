<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')
                ->constrained('product_packages')
                ->onDelete('cascade');
            $table->string('item'); // e.g. "1x Remote Control"
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_package_items');
    }
};
