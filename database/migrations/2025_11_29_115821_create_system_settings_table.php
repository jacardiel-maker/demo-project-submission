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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id('SettingID');
            $table->unsignedBigInteger('UpdatedBy');
            $table->date('DateUpdated');
            $table->string('Visitor_Fields');
            $table->string('Logging_Rules');
            $table->timestamps();

            $table->foreign('UpdatedBy')->references('StaffID')->on('staff');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
