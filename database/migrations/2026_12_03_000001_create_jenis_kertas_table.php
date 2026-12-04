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
        Schema::create('jenis_kertas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kertas');
            $table->string('gramatur')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->decimal('panjang_plano_cm', 8, 2)->default(100.00);
            $table->decimal('lebar_plano_cm', 8, 2)->default(65.00);
            $table->integer('harga_per_plano');
            $table->integer('biaya_potong_per_plano')->default(0);
            $table->integer('stok_plano')->default(100);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_kertas');
    }
};
