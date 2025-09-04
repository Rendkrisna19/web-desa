<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanPemerintahController extends Controller
{
    public function index()
    {
        return view('peraturan-pemerintah.index', [
            'title' => 'Peraturan Pemerintah'
        ]);
    }
}
