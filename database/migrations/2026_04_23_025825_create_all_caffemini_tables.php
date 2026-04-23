<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllCaffeminiTables extends Migration
{
    public function up()
    {
        // Tabel menus
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('Minuman');
            $table->integer('harga');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Tabel tables (meja)
        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_meja');
            $table->integer('kapasitas')->default(4);
            $table->string('qr_token')->unique()->nullable();
            $table->enum('status', ['available', 'occupied'])->default('available');
            $table->timestamps();
        });

        // Tabel pesanans
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->enum('tipe', ['dine_in', 'take_away']);
            $table->integer('meja')->nullable();
            $table->integer('total')->default(0);
            $table->enum('status', ['pending', 'dibayar', 'selesai'])->default('pending');
            $table->timestamps();
        });

        // Tabel detail_pesanans
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan');
            $table->foreignId('menu_id')->constrained('menus');
            $table->integer('jumlah');
            $table->integer('subtotal');
            $table->timestamps();
        });

        // Tabel pembayarans
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan');
            $table->enum('metode', ['tunai', 'qris', 'debit']);
            $table->integer('jumlah_bayar');
            $table->integer('kembalian')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('tables');
        Schema::dropIfExists('menus');
    }
}