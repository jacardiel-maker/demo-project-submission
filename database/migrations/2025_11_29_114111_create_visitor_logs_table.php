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
       Schema::create('visitor_log', function (Blueprint $table) {
            $table->id('VisitorLogID');
            $table->unsignedBigInteger('RecordID');
            $table->unsignedBigInteger('StaffID');
            $table->date('VisitDate');
            $table->date('LogDate');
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
        Schema::dropIfExists('visitor_logs');
    }
};
