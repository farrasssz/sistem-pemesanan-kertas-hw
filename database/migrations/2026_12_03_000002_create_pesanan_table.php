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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->string('sumber_pesanan')->default('web');
            $table->integer('nomor_urut')->default(1);
            $table->string('status_pesanan')->default('menunggu_konfirmasi');
            $table->integer('total_harga')->default(0);
            $table->text('catatan_pelanggan')->nullable();
            $table->text('catatan_pengelola')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
