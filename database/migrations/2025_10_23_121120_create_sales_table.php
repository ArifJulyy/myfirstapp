<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('id_transaksi')->unique();
        $table->string('brand');
        $table->string('model');
        $table->string('varian');
        $table->year('tahun_produk');
        $table->string('warna');
        $table->bigInteger('harga_unit');
        $table->integer('jumlah_unit');
        $table->bigInteger('total_penjualan');
        $table->string('pembayaran');
        $table->string('sales_name');
        $table->string('cabang_penjualan');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
    }
};
