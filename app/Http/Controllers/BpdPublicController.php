<?php

namespace App\Http\Controllers;

use App\Models\Bpd;

class BpdPublicController extends Controller
{
    public function index()
    {
        $items = Bpd::where('is_active',true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

        return view('bpd.index', compact('items'));
    }
}
