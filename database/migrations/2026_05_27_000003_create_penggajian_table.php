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
        Schema::create('penggajian', function (Blueprint $table) {
            $table->id('id_gaji');
            $table->unsignedBigInteger('id_karyawan');
            $table->string('periode_bulan', 7); // Format: 'YYYY-MM'
            $table->integer('total_lembur')->default(0);
            $table->integer('potongan_terlambat')->default(0);
            $table->integer('potongan_bpjs')->default(0);
            $table->integer('gaji_bersih')->default(0);
            $table->enum('status_bayar', ['Pending', 'Dibayar'])->default('Pending');
            $table->timestamps();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian');
    }
};
