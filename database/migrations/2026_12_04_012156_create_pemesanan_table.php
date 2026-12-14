<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 20);
            $table->enum('paket_rental', ['Lepas Kunci', 'All-in', 'Luar Kota']);
            $table->date('tanggal_sewa');
            $table->time('jam_mulai');
            $table->date('tanggal_selesai');
            $table->time('jam_selesai');
            $table->unsignedBigInteger('total_harga');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};