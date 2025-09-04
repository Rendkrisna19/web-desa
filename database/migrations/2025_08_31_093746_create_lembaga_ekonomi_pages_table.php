<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('lembaga_ekonomi_pages', function (Blueprint $t) {
            $t->id();
            $t->string('jenis')->unique();        // 'bumdes' | 'kopdes'
            $t->string('judul')->nullable();      // Judul halaman
            $t->longText('visi')->nullable();     // teks multiline
            $t->longText('misi')->nullable();     // teks multiline
            $t->longText('deskripsi')->nullable();
            $t->string('image_path')->nullable(); // storage path
            $t->timestamps();
        });

        // seed 2 baris default supaya langsung bisa diedit
        DB::table('lembaga_ekonomi_pages')->insert([
            ['jenis'=>'bumdes','judul'=>'BUMDes','created_at'=>now(),'updated_at'=>now()],
            ['jenis'=>'kopdes','judul'=>'KopDes','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
    public function down(): void { Schema::dropIfExists('lembaga_ekonomi_pages'); }
};
