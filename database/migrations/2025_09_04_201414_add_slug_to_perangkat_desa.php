<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // UBAH sesuai tabelmu:
        $tableName = 'perangkat_desas';
        // $tableName = 'perangkat_desa';

        // 1) Tambah kolom slug jika belum ada
        if (!Schema::hasColumn($tableName, 'slug')) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('title');
            });
        } else {
            // 2) Pastikan nullable (agar tidak error saat backfill)
            // Catatan: alter ke nullable biasanya butuh doctrine/dbal.
            // Untuk MySQL bisa raw SQL sederhana:
            try {
                DB::statement("ALTER TABLE `$tableName` MODIFY `slug` VARCHAR(255) NULL");
            } catch (\Throwable $e) {
                // kalau gagal (mis. bukan MySQL), abaikan—kolom sudah ada.
            }

            // 3) Pastikan unique index ada
            // cek index:
            $indexes = DB::select("SHOW INDEX FROM `$tableName` WHERE Column_name = 'slug'");
            $hasUnique = collect($indexes)->contains(function ($idx) {
                return (int)$idx->Non_unique === 0;
            });
            if (!$hasUnique) {
                try {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->unique('slug');
                    });
                } catch (\Throwable $e) {
                    // abaikan jika sudah ada dengan nama berbeda
                }
            }
        }

        // 4) Backfill slug kosong
        $rows = DB::table($tableName)->select('id', 'title', 'slug')->get();
        $used = [];

        // kumpulkan slug yang sudah ada untuk menghindari tabrakan
        foreach ($rows as $r) {
            if ($r->slug) $used[$r->slug] = true;
        }

        $makeUnique = function ($base) use (&$used) {
            $slug = $base;
            $i = 2;
            while (isset($used[$slug])) {
                $slug = $base.'-'.$i;
                $i++;
            }
            $used[$slug] = true;
            return $slug;
        };

        foreach ($rows as $r) {
            if (!$r->slug || $r->slug === '') {
                $base = Str::slug($r->title ?: 'perangkat-desa');
                if ($base === '') $base = 'perangkat-desa';
                $slug = $makeUnique($base);
                DB::table($tableName)->where('id', $r->id)->update(['slug' => $slug]);
            }
        }
    }

    public function down(): void
    {
        $tableName = 'perangkat_desas';
        // $tableName = 'perangkat_desa';

        if (Schema::hasColumn($tableName, 'slug')) {
            Schema::table($tableName, function (Blueprint $table) {
                try { $table->dropUnique(['slug']); } catch (\Throwable $e) {}
                $table->dropColumn('slug');
            });
        }
    }
};
