<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supply_request', function (Blueprint $table) {
            $table->id('supply_requestID');
            $table->unsignedBigInteger('formID');
            $table->unsignedBigInteger('itemID');
            $table->integer('quantity_issued');
            $table->unsignedBigInteger('issuedByID');
            $table->enum('request_status', ['pending', 'approved', 'declined', 'fulfilled'])->default('pending');
            $table->timestamps();

            $table->foreign('formID')->references('formID')->on('request_form')->onDelete('cascade');
            $table->foreign('itemID')->references('itemID')->on('supplyItems')->onDelete('cascade');
            $table->foreign('issuedByID')->references('userid')->on('user')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_request');
    }
};
