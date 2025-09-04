<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanBupatiController extends Controller
{
    public function index()
    {
        return view('peraturan-bupati.index', [
            'title' => 'Peraturan bupati'
        ]);
    }
}
