<?php

namespace App\Http\Controllers\LembagaEkonomi;

use App\Http\Controllers\Controller;
use App\Models\LembagaEkonomiPage;

class KopdesController extends Controller
{
    public function index()
    {
        $page = LembagaEkonomiPage::firstWhere('jenis','kopdes');
        return view('lembaga-ekonomi.kopdes', compact('page'));
    }
}
