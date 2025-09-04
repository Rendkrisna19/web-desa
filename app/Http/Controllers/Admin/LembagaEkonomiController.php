<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LembagaEkonomiPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LembagaEkonomiController extends Controller
{
    public function index()
    {
        $bumdes = LembagaEkonomiPage::firstWhere('jenis','bumdes');
        $kopdes = LembagaEkonomiPage::firstWhere('jenis','kopdes');
        return view('admin.lembaga-ekonomi.index', compact('bumdes','kopdes'));
    }

    public function edit(string $jenis)
    {
        abort_unless(in_array($jenis, ['bumdes','kopdes']), 404);
        $page = LembagaEkonomiPage::firstWhere('jenis',$jenis);
        if (!$page) { // jaga-jaga kalau seed hilang
            $page = LembagaEkonomiPage::create(['jenis'=>$jenis,'judul'=>strtoupper($jenis)]);
        }
        return view('admin.lembaga-ekonomi.edit', compact('page'));
    }

    public function update(Request $r, string $jenis)
    {
        abort_unless(in_array($jenis, ['bumdes','kopdes']), 404);
        $page = LembagaEkonomiPage::firstWhere('jenis',$jenis) ?? new LembagaEkonomiPage(['jenis'=>$jenis]);

        $data = $r->validate([
            'judul'     => 'required|string|max:120',
            'visi'      => 'nullable|string',
            'misi'      => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'image'     => 'nullable|file|image|max:2048', // jpg/png/webp <2MB
        ]);

        if ($r->hasFile('image')) {
            if ($page->image_path) Storage::disk('public')->delete($page->image_path);
            $data['image_path'] = $r->file('image')->store('lembaga-ekonomi', 'public');
        }

        $page->fill($data)->save();

        return redirect()->route('admin.le.index')->with('ok', ucfirst($jenis).' berhasil diperbarui.');
    }

    
}
