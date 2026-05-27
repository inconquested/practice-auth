<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crud_images', function (Blueprint $table) {
            $table->id('with_images_id');
            $table->string('title');
            $table->integer('qty');
            $table->text('description');
            $table->string('image_url')->nullable();
            $table->decimal('qlty',8,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crud_images');
    }
};
