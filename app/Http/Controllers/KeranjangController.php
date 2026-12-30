<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(): View
    {
        $keranjang = session('keranjang', []);
        $produkMap = Produk::query()
            ->whereIn('id', collect($keranjang)->pluck('produk_id')->filter()->all())
            ->get()
            ->keyBy('id');

        $keranjang = collect($keranjang)->map(function (array $item) use ($produkMap) {
            $produk = $produkMap->get((int) $item['produk_id']);
            $item['stok'] = $produk?->stok ?? 0;
            $item['tersedia'] = $produk?->tersedia === true;
            if ($produk) {
                $item['nama'] = $produk->nama;
                $item['harga'] = (float) $produk->harga;
                $item['gambar'] = $produk->gambar;
            }
            return $item;
        })->all();

        session()->put('keranjang', $keranjang);
        $total = collect($keranjang)->sum(fn (array $item) => (float) $item['harga'] * (int) $item['jumlah']);

        return view('keranjang', compact('keranjang', 'total'));
    }

    public function tambah(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'produk_id' => ['required'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);
        $produk = Produk::query()
            ->where('id', $data['produk_id'])
            ->where('tersedia', true)
            ->first();
        if (!$produk) {
            return back()->with('error', 'Produk tidak tersedia.');
        }
        $jumlahTambah = (int) ($data['jumlah'] ?? 1);
        $keranjang = session('keranjang', []);
        $index = collect($keranjang)->search(fn (array $item) => (string) $item['produk_id'] === (string) $produk->id);
        $jumlahSaatIni = $index === false ? 0 : (int) $keranjang[$index]['jumlah'];
        $jumlahBaru = $jumlahSaatIni + $jumlahTambah;
        if ($jumlahBaru > (int) $produk->stok) {
            return back()->with('error', "Stok {$produk->nama} tersisa {$produk->stok}. Jumlah keranjang tidak boleh melebihi stok.");
        }
        $item = [
            'produk_id' => $produk->id,
            'nama' => $produk->nama,
            'harga' => (float) $produk->harga,
            'gambar' => $produk->gambar,
            'jumlah' => $jumlahBaru,
            'stok' => (int) $produk->stok,
        ];
        if ($index === false) {
            $keranjang[] = $item;
        } else {
            $keranjang[$index] = $item;
        }
        session()->put('keranjang', $keranjang);
        return back()->with('success', "{$produk->nama} ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $produk): RedirectResponse
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);
        $produkData = Produk::query()->where('id', $produk)->where('tersedia', true)->first();
        if (!$produkData) {
            return back()->with('error', 'Produk tidak tersedia.');
        }
        if ((int) $data['jumlah'] > (int) $produkData->stok) {
            return back()->with('error', "Stok {$produkData->nama} tersisa {$produkData->stok}.");
        }
        $keranjang = session('keranjang', []);
        $index = collect($keranjang)->search(fn (array $item) => (int) $item['produk_id'] === $produk);
        if ($index === false) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }
        $keranjang[$index]['jumlah'] = (int) $data['jumlah'];
        $keranjang[$index]['stok'] = (int) $produkData->stok;
        session()->put('keranjang', $keranjang);
        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function hapus(int $produk): RedirectResponse
    {
        $keranjang = session('keranjang', []);
        $keranjang = collect($keranjang)
            ->reject(fn (array $item) => (int) $item['produk_id'] === $produk)
            ->values()
            ->all();
        session()->put('keranjang', $keranjang);
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
