<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(): View
    {
        $produk = Produk::query()
            ->where('tersedia', true)
            ->orderBy('nama')
            ->get();

        return view('produk', compact('produk'));
    }
}
