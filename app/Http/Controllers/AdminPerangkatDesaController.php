<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPerangkatDesaController extends Controller
{
    public function index()
    {
        $item = PerangkatDesa::first();
        return view('admin.perangkat-desa.index', compact('item'));
    }

    public function create()
    {
        if (PerangkatDesa::exists()) {
            return redirect()->route('admin.perangkat-desa.edit', PerangkatDesa::first()->id);
        }
        return view('admin.perangkat-desa.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'       => ['required','string','max:160'],
            'image'       => ['nullable','image','max:3072'],
            'intro'       => ['nullable','string'],
            'penjelasan'  => ['nullable','string'],   // <- satu kolom
            'is_active'   => ['nullable','in:0,1'],
        ]);
        $data['is_active'] = $r->input('is_active','0') === '1';

        if ($r->hasFile('image')) {
            $data['image_path'] = $r->file('image')->store('perangkat-desa','public');
        }

        PerangkatDesa::create($data);

        return redirect()->route('admin.perangkat-desa.index')->with('ok','Data disimpan.');
    }

    public function edit(PerangkatDesa $perangkat_desa)
    {
        return view('admin.perangkat-desa.edit', ['item'=>$perangkat_desa]);
    }

    public function update(Request $r, PerangkatDesa $perangkat_desa)
    {
        $data = $r->validate([
            'title'       => ['required','string','max:160'],
            'image'       => ['nullable','image','max:3072'],
            'intro'       => ['nullable','string'],
            'penjelasan'  => ['nullable','string'],
            'is_active'   => ['nullable','in:0,1'],
        ]);
        $data['is_active'] = $r->input('is_active','0') === '1';

        if ($r->hasFile('image')) {
            if ($perangkat_desa->image_path) {
                try { Storage::disk('public')->delete($perangkat_desa->image_path); } catch (\Throwable $e) {}
            }
            $data['image_path'] = $r->file('image')->store('perangkat-desa','public');
        }

        $perangkat_desa->update($data);

        return redirect()->route('admin.perangkat-desa.index')->with('ok','Data diperbarui.');
    }

    public function destroy(PerangkatDesa $perangkat_desa)
    {
        if ($perangkat_desa->image_path) {
            try { Storage::disk('public')->delete($perangkat_desa->image_path); } catch (\Throwable $e) {}
        }
        $perangkat_desa->delete();

        return redirect()->route('admin.perangkat-desa.index')->with('ok','Data dihapus.');
    }
}
