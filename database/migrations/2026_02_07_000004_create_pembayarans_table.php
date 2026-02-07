<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran', 20)->unique();
            $table->foreignId('kode_pendaftaran', 20)->constrained('calon_mahasiswas')->cascadeOnDelete();
            $table->foreignId('kode_program_studi', 10)->constrained('program_studis')->cascadeOnDelete();
            $table->decimal('jumlah_pembayaran', 12, 2);
            $table->enum('status_pembayaran', ['pending', 'lunas', 'gagal'])->default('pending');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->dateTime('tanggal_pembayaran')->nullable();
            $table->text('bukti_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
