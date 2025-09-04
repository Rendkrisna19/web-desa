<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UndangUndangController extends Controller
{
    public function index()
    {
        return view('undang-undang.index', [
            'title' => 'Undang-Undang'
        ]);
    }
}
