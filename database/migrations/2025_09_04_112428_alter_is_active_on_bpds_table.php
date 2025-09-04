<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // butuh doctrine/dbal untuk change(); kalau belum, jalankan composer require doctrine/dbal
        Schema::table('bpds', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->change();
            $table->unsignedInteger('sort_order')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('bpds', function (Blueprint $table) {
            // kembalikan sesuai tipe lama jika perlu
            $table->boolean('is_active')->default(true)->change();
            $table->unsignedInteger('sort_order')->default(0)->change();
        });
    }
};
