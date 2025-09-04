<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProdukHukumDesa; // tambahkan import model

class ProdukHukumController extends Controller
{
    public function index()
    {
        $items = ProdukHukumDesa::latest('tanggal_upload')->paginate(10);
        return view('produk-hukum.index', compact('items'));
    }
}
