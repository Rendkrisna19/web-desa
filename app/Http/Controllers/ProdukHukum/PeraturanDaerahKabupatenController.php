<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanDaerahKabupatenController extends Controller
{
     public function index()
    {
        return view('peraturan-daerah-kabupaten.index', [
            'title' => 'Peraturan daerah Kabupaten'
        ]);
    }
}
