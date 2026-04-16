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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('id_pengurus')->nullable()->constrained('pengurus')->onDelete('set null');
            $table->enum('role', ['admin', 'bendahara', 'sekretaris', 'viewer'])->default('viewer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_pengurus']);
            $table->dropColumn(['id_pengurus', 'role']);
        });
    }
};
