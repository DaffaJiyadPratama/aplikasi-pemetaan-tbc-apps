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
        Schema::table('data_pasientb', function (Blueprint $table) {
            $table->decimal('Latitude', 10, 8)->nullable();
            $table->decimal('Longitude', 11, 8)->nullable();
            $table->decimal('Jittered_Latitude', 10, 8)->nullable();
            $table->decimal('Jittered_Longitude', 11, 8)->nullable();
            $table->decimal('KDE', 10, 3)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_pasientb', function (Blueprint $table) {
            //
        });
    }
};
