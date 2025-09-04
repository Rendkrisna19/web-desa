<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerpuController extends Controller
{
     public function index()
    {
        return view('perpu.index', [
            'title' => 'Peraturan Pemerintah Pengganti Undang-Undang'
        ]);
    }
}
