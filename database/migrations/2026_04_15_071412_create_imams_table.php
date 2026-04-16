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
        Schema::create('imams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_masjid')->constrained('masjids')->onDelete('cascade');
            $table->string('nama');
            $table->string('gelar')->nullable();
            $table->string('spesialisasi')->nullable();
            $table->string('no_telp')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imams');
    }
};
