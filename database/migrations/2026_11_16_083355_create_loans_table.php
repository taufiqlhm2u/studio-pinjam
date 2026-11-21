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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peminjam_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('no_pjm')->unique();
            $table->string('keperluan');
            $table->integer('jumlah');
            $table->date('tgl_pengajuan')->nullable();
            $table->date('tgl_dipinjam')->nullable();
            $table->date('max_kembali')->nullable();
            $table->string('catatan')->nullable();
            $table->enum('status', ['menunggu', 'ditolak', 'dibatalkan', 'dipinjam', 'dikembalikan', 'ajukan_kembali'])->default('menunggu');
            $table->timestamps();

            // $table->foreign('peminjam_id')->on('users')->refrences('id')->cascade('delete');
            // $table->foreign('petugas_id')->on('users')->refrences('id')->cascade('delete');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
