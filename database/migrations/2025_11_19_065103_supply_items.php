<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplyItems', function (Blueprint $table) {
            $table->id('itemID');
            $table->unsignedBigInteger('adminID')->nullable();
            $table->string('itemName');
            $table->string('category');
            $table->integer('quantity');
            $table->timestamps();

            $table->foreign('adminID')->references('userid')->on('user')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplyItems');
    }
};