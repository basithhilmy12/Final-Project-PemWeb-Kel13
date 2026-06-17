<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('dokter')->onDelete('cascade');
            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');
            $table->enum('jenis_layanan', ['BPJS', 'Non-BPJS'])->default('Non-BPJS');
            $table->string('nomor_bpjs_rujukan')->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status', ['Pending', 'Dikonfirmasi', 'Selesai', 'Batal'])->default('Pending');
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
