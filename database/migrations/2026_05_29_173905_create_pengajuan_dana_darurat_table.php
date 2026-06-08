<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_dana_darurat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id');

            $table->bigInteger('nominal');

            $table->date('tanggal_pengajuan');

            $table->date('tanggal_cair');

            $table->boolean('sudah_cair')
                  ->default(false);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'pengajuan_dana_darurat'
        );
    }
};
