<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            $table->bigInteger('budget_bulanan')
                  ->default(0);

            $table->bigInteger('dana_darurat')
                  ->default(0);
        
            $table->unsignedTinyInteger('bulan_budget')
                  ->nullable();

            $table->unsignedSmallInteger('tahun_budget')
                  ->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
