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
        Schema::create('infak_sedekah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_masjid')->constrained('masjids')->onDelete('cascade');
            $table->string('nama_donatur')->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->enum('jenis', ['infak', 'sedekah', 'wakaf', 'zakat']);
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infak_sedekah');
    }
};
