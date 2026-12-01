<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_row_id')->constrained('kriterias')->cascadeOnDelete();
            $table->foreignId('kriteria_col_id')->constrained('kriterias')->cascadeOnDelete();
            $table->decimal('nilai', 12, 6);
            $table->timestamps();
            $table->unique(['kriteria_row_id', 'kriteria_col_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};