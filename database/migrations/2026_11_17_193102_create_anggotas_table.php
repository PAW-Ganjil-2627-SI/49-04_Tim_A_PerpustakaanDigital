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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kartu')->unique();
            $table->string('nama', 100);
            $table->string('email')->unique();
            $table->string('no_telepon', 20);
            $table->text('alamat');
            $table->date('tanggal_daftar');
            $table->date('tanggal_berakhir');
            $table->foreignId('tipe_keanggotaan_id')
            ->constrained('tipe_keanggotaans')
            ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
