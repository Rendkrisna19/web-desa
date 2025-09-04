<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanMenteriLembagaController extends Controller
{
     public function index()
    {
        return view('peraturan-menteri.index', [
            'title' => 'Peraturan Menteri/Lembaga'
        ]);
    }
}
