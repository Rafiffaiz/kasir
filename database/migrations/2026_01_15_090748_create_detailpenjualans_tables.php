<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detailpenjualans', function (Blueprint $table) {
            $table->id('DetailPenjualanId');

            $table->unsignedBigInteger('PenjualanID');
            $table->unsignedBigInteger('ProdukId');

            $table->integer('JumlahProduk');
            $table->decimal('Subtotal', 10, 2);

            // FK ke penjualans
            $table->foreign('PenjualanID')
                  ->references('PenjualanID')
                  ->on('penjualans')
                  ->onDelete('cascade');

            // FK ke produks
            $table->foreign('ProdukId')
                  ->references('ProdukId')
                  ->on('produks')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detailpenjualans');
    }
};
