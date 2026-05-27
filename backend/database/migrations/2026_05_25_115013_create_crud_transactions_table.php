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
        Schema::create('crud_transactions', function (Blueprint $table) {
            $table->id('transaction_id');
            $table->string('title');
            $table->integer('qty');
            $table->text('description');
            $table->decimal('qlty',8,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crud_transactions');
    }
};
