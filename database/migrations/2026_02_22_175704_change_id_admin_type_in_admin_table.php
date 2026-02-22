<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            // Mengubah tipe data menjadi string (VARCHAR) agar bisa menampung ID panjang
            $table->string('id_admin', 20)->change();
        });
    }

    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->integer('id_admin')->change();
        });
    }
};