<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $table = 'perangkat_desas'; // ganti ke 'perangkat_desa' kalau pakai singular

        // Tambah kolom 'penjelasan' bila belum ada
        if (!Schema::hasColumn($table, 'penjelasan')) {
            Schema::table($table, function (Blueprint $t) {
                $t->longText('penjelasan')->nullable()->after('intro');
            });
        }

        // Backfill: gabungkan tugas + wewenang + daftar_nama -> penjelasan
        // Format sederhana dengan heading
        $rows = DB::table($table)->select('id','penjelasan','tugas','wewenang','daftar_nama')->get();
        foreach ($rows as $r) {
            if (empty($r->penjelasan)) {
                $parts = [];
                if (!empty($r->tugas)) {
                    $parts[] = "Tugas:\n".$r->tugas;
                }
                if (!empty($r->wewenang)) {
                    $parts[] = "Wewenang:\n".$r->wewenang;
                }
                if (!empty($r->daftar_nama)) {
                    $parts[] = "Daftar Nama:\n".$r->daftar_nama;
                }
                $combined = trim(implode("\n\n", $parts));
                if ($combined !== '') {
                    DB::table($table)->where('id', $r->id)->update(['penjelasan' => $combined]);
                }
            }
        }

        // Hapus kolom lama bila ada (opsional; aman kalau sudah tidak dipakai)
        Schema::table($table, function (Blueprint $t) use ($table) {
            foreach (['tugas','wewenang','daftar_nama'] as $col) {
                if (Schema::hasColumn($table, $col)) {
                    $t->dropColumn($col);
                }
            }
        });
    }

    public function down(): void
    {
        $table = 'perangkat_desas'; // ganti ke 'perangkat_desa' jika perlu

        // Kembalikan kolom lama sebagai nullable (tanpa split balik isinya)
        Schema::table($table, function (Blueprint $t) use ($table) {
            foreach (['tugas','wewenang','daftar_nama'] as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    $t->longText($col)->nullable()->after('penjelasan');
                }
            }
        });

        // Opsional: kosongkan penjelasan (tidak diwajibkan)
        // Schema::table($table, fn(Blueprint $t) => $t->dropColumn('penjelasan'));
        if (Schema::hasColumn($table, 'penjelasan')) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('penjelasan');
            });
        }
    }
};
