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
        Schema::create('khatib_jumats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_masjid')->constrained('masjids')->onDelete('cascade');
            $table->foreignId('id_imam')->constrained('imams')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('tema_khutbah');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khatib_jumats');
    }
};
