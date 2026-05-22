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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreIgnId('siswa_id');
            $table->foreIgnId('spp_id');
            $table->foreIgnId('pengguna_id');
            $table->date('pay_date');
            $table->string('month');
            $table->integer('amount');
            $table->enum('status',['lunas','belum']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
