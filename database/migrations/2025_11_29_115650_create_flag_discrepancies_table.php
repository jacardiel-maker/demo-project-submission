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
        Schema::create('flag_discrepancy', function (Blueprint $table) {
            $table->id('DiscrepancyID');
            $table->unsignedBigInteger('RecordID');
            $table->unsignedBigInteger('StaffID');
            $table->string('Description');
            $table->date('Date_Flagged');
            $table->string('DiscrepancyStatus')->default('Pending');
            $table->timestamps();

            $table->foreign('RecordID')->references('RecordID')->on('visitor_record');
            $table->foreign('StaffID')->references('StaffID')->on('staff');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flag_discrepancies');
    }
};
