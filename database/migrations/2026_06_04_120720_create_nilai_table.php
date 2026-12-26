<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_mapel_id')->constrained('kelas_mapel')->cascadeOnDelete();

            $table->unsignedTinyInteger('nilai_tugas');
            $table->unsignedTinyInteger('nilai_uts');
            $table->unsignedTinyInteger('nilai_uas');

            $table->boolean('is_validated')->default(false);
            $table->timestamps();

            // Satu siswa hanya punya satu baris nilai per ploting kelas_mapel.
            $table->unique(['siswa_id', 'kelas_mapel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
