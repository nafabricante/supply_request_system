<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_form', function (Blueprint $table) {
            $table->id('formID');
            $table->unsignedBigInteger('requesterID');
            $table->unsignedBigInteger('itemID');
            $table->integer('quantity');
            $table->string('purpose')->nullable();
            $table->enum('request_status', ['pending', 'approved', 'declined', 'fulfilled'])->default('pending');
            $table->unsignedBigInteger('approvedByID')->nullable();
            $table->timestamps();

            $table->foreign('requesterID')->references('userid')->on('user')->onDelete('cascade');
            $table->foreign('itemID')->references('itemID')->on('supplyItems')->onDelete('cascade');
            $table->foreign('approvedByID')->references('userid')->on('user')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_form');
    }
};