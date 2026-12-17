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
            $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade');
            $table->enum('metode', ['tunai', 'qris']);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status_pembayaran', ['menunggu', 'lunas', 'ditolak'])->default('menunggu');
            $table->decimal('jumlah', 10, 2);
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};