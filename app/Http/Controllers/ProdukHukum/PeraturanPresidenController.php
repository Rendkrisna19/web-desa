<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeraturanPresidenController extends Controller
{
    public function index()
    {
        return view('peraturan-presiden.index', [
            'title' => 'Peraturan Presiden'
        ]);
    }
}
