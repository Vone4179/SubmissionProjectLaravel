<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alternatifs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique(); // A1..A510
            $table->string('provinsi', 100);
            $table->string('kab_kota', 150);
            $table->string('status_imputasi', 20)->default('Tidak');
            $table->decimal('c1_timbulan', 12, 2);
            $table->decimal('c2_belum_terkelola', 8, 2);
            $table->integer('c3_bsu');
            $table->integer('c4_bsi');
            $table->tinyInteger('c5_rips'); // Skor 1-5
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatifs');
    }
};