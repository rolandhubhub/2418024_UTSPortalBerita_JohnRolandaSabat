<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('beritas', function (Blueprint $table) {
        // Tambahkan kolom kategori dan image setelah kolom judul
        $table->string('kategori')->after('judul')->nullable(); // nullable agar data lama tidak error
        $table->string('image')->after('kategori')->nullable();
    });
}

public function down()
{
    Schema::table('beritas', function (Blueprint $table) {
        // Untuk membatalkan migrasi (jika error)
        $table->dropColumn(['kategori', 'image']);
    });
}
};
