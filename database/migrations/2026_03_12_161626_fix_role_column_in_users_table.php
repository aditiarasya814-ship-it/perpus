<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            // Kita ubah jadi string biasa biar bebas mau isi admin atau peminjam
            $table->string('role')->default('peminjam')->change();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['peminjam'])->change();
        });
    }
};