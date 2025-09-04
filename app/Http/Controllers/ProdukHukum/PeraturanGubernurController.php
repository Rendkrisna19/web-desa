<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanGubernurController extends Controller
{
    public function index()
    {
        return view('peraturan-gubernur.index', [
            'title' => 'Peraturan Gubernur'
        ]);
    }
}
