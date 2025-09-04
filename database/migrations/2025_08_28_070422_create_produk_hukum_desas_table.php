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
    Schema::create('produk_hukum_desas', function (Blueprint $t) {
        $t->id();
        $t->string('judul');              // Judul Informasi
        $t->integer('tahun')->nullable(); // Tahun
        $t->string('kategori')->nullable(); // misal: Informasi Setiap Saat
        $t->timestamp('tanggal_upload')->nullable(); // optional
        $t->string('file_path')->nullable(); // path file pdf
        $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_hukum_desas');
    }
};
