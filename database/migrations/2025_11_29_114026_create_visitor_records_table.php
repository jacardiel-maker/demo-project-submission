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
        Schema::create('visitor_record', function (Blueprint $table) {
            $table->id('RecordID');
            $table->unsignedBigInteger('VisitorID');
            $table->unsignedBigInteger('PersonBeingVisited');
            $table->Time('Checkin');
            $table->Time('Checkout')->nullable();
            $table->string('RecordStatus')->default('Active');
            $table->timestamps();

            $table->foreign('VisitorID')->references('VisitorID')->on('visitors');
            $table->foreign('PersonBeingVisited')->references('PersonID')->on('person_being_visited');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_records');
    }
};
