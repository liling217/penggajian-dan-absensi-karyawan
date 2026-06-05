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
        Schema::create('lembur_cuti', function (Blueprint $table) {
            $table->id('id_pengajuan');
            $table->unsignedBigInteger('id_karyawan');
            $table->enum('jenis', ['Lembur', 'Cuti']);
            $table->integer('durasi'); // hours for Overtime, days for Leave
            $table->enum('status_persetujuan', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
            $table->text('keterangan')->nullable();
            $table->string('bukti')->nullable(); // Uploaded file path
            $table->timestamps();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lembur_cuti');
    }
};
