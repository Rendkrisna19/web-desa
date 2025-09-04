<?php

namespace App\Http\Controllers\ProdukHukum;

use App\Http\Controllers\Controller;
use App\Models\ProdukHukumDesa;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProdukHukumDesaPublicController extends Controller
{
    public function index()
    {
        $items = ProdukHukumDesa::latest('tanggal_upload')->paginate(10);
        return view('produk-hukum.index', compact('items'));
    }

    public function file($id): StreamedResponse
    {
        $item = ProdukHukumDesa::findOrFail($id);
        abort_unless($item->file_path && Storage::disk('public')->exists($item->file_path), 404);

        // buka inline di tab
        return Storage::disk('public')->response(
            $item->file_path,
            str($item->judul)->slug('_').'.pdf'
        );
        // kalau mau paksa download: ->download(...)
    }
}
