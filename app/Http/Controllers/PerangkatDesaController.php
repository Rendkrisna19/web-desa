<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDesa;

class PerangkatDesaController extends Controller
{
    public function index()
    {
        // pilih yang aktif, kalau tidak ada ambil terbaru
        $item = PerangkatDesa::orderByDesc('is_active')
            ->orderByDesc('updated_at')
            ->first();

        return view('perangkat-desa.index', ['item' => $item]);
    }
}
