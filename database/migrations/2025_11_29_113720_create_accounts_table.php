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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id('AccountID');
            $table->unsignedBigInteger('StaffID');
            $table->string('Username');
            $table->string('Password');
            $table->enum('Role', ['Admin', 'Security', 'Reception'])->default('Admin');
            $table->timestamps();

            $table->foreign('StaffID')->references('StaffID')->on('staff')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
