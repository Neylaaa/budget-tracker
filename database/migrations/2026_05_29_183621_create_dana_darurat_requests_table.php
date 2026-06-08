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
        Schema::create('dana_darurat_requests', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id');

            $table->bigInteger('nominal');

            $table->date('tanggal_pengajuan');

            $table->date('tanggal_cair');

            $table->enum('status', [
                'pending',
                'cair'
            ])->default('pending');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dana_darurat_requests');
    }
};
