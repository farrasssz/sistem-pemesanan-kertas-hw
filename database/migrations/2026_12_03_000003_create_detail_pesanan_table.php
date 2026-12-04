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
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('jenis_kertas_id')->constrained('jenis_kertas');
            $table->decimal('panjang_potong_cm', 8, 2);
            $table->decimal('lebar_potong_cm', 8, 2);
            $table->integer('jumlah_potongan_diminta');
            $table->string('orientasi_potong')->default('normal');
            $table->integer('hasil_per_plano');
            $table->integer('jumlah_plano_dipakai');
            $table->integer('harga_satuan_plano');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
