<?php

namespace App\Http\Controllers\LembagaEkonomi;

use App\Http\Controllers\Controller;
use App\Models\LembagaEkonomiPage;

class BumdesController extends Controller
{
    public function index()
    {
        $page = LembagaEkonomiPage::firstWhere('jenis','bumdes');
        return view('lembaga-ekonomi.bumdes', compact('page'));
    }
}
