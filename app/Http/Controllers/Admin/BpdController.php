<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bpd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BpdController extends Controller
{
    public function index()
    {
        $items = Bpd::orderBy('sort_order')->orderByDesc('id')->paginate(15);
        return view('admin.bpd.index', compact('items'));
    }

    public function create()
    {
        return view('admin.bpd.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:160'],
            'description' => ['nullable','string'],
            'sort_order'  => ['nullable','integer','min:0'],
            'is_active'   => ['nullable','in:0,1'],         // <- jangan boolean
            'image'       => ['nullable','image','max:2048'],
        ]);

        // normalisasi checkbox: kiriman '1' / '0'
        $data['is_active'] = $request->input('is_active', '0') === '1';

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('bpd', 'public');
        }

        Bpd::create($data);

        return redirect()->route('admin.bpd.index')->with('ok','BPD berhasil ditambahkan.');
    }

    public function edit(Bpd $bpd)
    {
        return view('admin.bpd.edit', ['item' => $bpd]);
    }

    public function update(Request $request, Bpd $bpd)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:160'],
            'description' => ['nullable','string'],
            'sort_order'  => ['nullable','integer','min:0'],
            'is_active'   => ['nullable','in:0,1'],         // <- jangan boolean
            'image'       => ['nullable','image','max:2048'],
        ]);

        $data['is_active'] = $request->input('is_active', '0') === '1';

        if ($request->hasFile('image')) {
            if ($bpd->image_path) {
                Storage::disk('public')->delete($bpd->image_path);
            }
            $data['image_path'] = $request->file('image')->store('bpd', 'public');
        }

        $bpd->update($data);

        return redirect()->route('admin.bpd.index')->with('ok','BPD berhasil diperbarui.');
    }

    public function destroy(Bpd $bpd)
    {
        if ($bpd->image_path) {
            Storage::disk('public')->delete($bpd->image_path);
        }
        $bpd->delete();

        return back()->with('ok','BPD berhasil dihapus.');
    }
}
