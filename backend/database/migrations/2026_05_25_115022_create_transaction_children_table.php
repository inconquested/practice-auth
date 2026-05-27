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
        Schema::create('transaction_children', function (Blueprint $table) {
            $table->id('transaction_child_id');
            $table->string('key');
            $table->decimal('value',8,2);
            $table->foreignId('transaction_id')->references('transaction_id')->on('crud_transactions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_children');
    }
};
