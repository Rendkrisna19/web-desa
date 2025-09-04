<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdukHukumDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProdukHukumDesaController extends Controller
{
    public function index()
    {
        $items = ProdukHukumDesa::latest('created_at')->paginate(15);
        return view('admin.produk-hukum-desa.index', compact('items'));
    }

    public function create()
    {
        return view('admin.produk-hukum-desa.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'judul'    => 'required|string|max:255',
            'tahun'    => 'nullable|integer|digits:4',
            'kategori' => 'nullable|string|max:100',
            'file'     => 'nullable|file|mimes:pdf|max:5120',
        ]);
        $data['tanggal_upload'] = now();
        $data['created_by'] = $r->user()->id ?? null;

        if ($r->hasFile('file')) {
            $data['file_path'] = $r->file('file')->store('produk-hukum-desa', 'public');
        }

        ProdukHukumDesa::create($data);
        return redirect()->route('admin.produk-hukum-desa.index')->with('ok', 'Data berhasil ditambahkan.');
    }

    public function edit(ProdukHukumDesa $produk_hukum_desa)
    {
        return view('admin.produk-hukum-desa.edit', ['item' => $produk_hukum_desa]);
    }

    public function update(Request $r, ProdukHukumDesa $produk_hukum_desa)
    {
        $data = $r->validate([
            'judul'    => 'required|string|max:255',
            'tahun'    => 'nullable|integer|digits:4',
            'kategori' => 'nullable|string|max:100',
            'file'     => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($r->hasFile('file')) {
            if ($produk_hukum_desa->file_path) {
                Storage::disk('public')->delete($produk_hukum_desa->file_path);
            }
            $data['file_path'] = $r->file('file')->store('produk-hukum-desa', 'public');
        }

        $produk_hukum_desa->update($data);
        return redirect()->route('admin.produk-hukum-desa.index')->with('ok', 'Data berhasil diupdate.');
    }

    public function destroy(ProdukHukumDesa $produk_hukum_desa)
    {
        if ($produk_hukum_desa->file_path) {
            Storage::disk('public')->delete($produk_hukum_desa->file_path);
        }
        $produk_hukum_desa->delete();
        return back()->with('ok', 'Data berhasil dihapus.');
    }

    // unduh dari panel admin (opsional)
    public function download($id)
    {
        $item = ProdukHukumDesa::findOrFail($id);
        abort_unless($item->file_path && Storage::disk('public')->exists($item->file_path), 404);
        return Storage::disk('public')->download($item->file_path, str($item->judul)->slug('_') . '.pdf');
    }


    public function file($id): StreamedResponse
    {
        $item = ProdukHukumDesa::findOrFail($id);
        abort_unless($item->file_path && Storage::disk('public')->exists($item->file_path), 404);

        // stream inline (dibuka di tab)
        return Storage::disk('public')->response($item->file_path, str($item->judul)->slug('_') . '.pdf');
        // kalau mau langsung download pakai ->download() seperti di admin
    }
}
