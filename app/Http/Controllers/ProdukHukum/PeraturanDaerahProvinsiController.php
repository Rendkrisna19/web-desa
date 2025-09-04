<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanDaerahProvinsiController extends Controller
{
     public function index()
    {
        return view('peraturan-daerah.index', [
            'title' => 'Peraturan daerah Provinsi'
        ]);
    }
}
