<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('produk.index')->with('error', 'Keranjang kosong. Pilih produk terlebih dahulu.');
        }
        $produkMap = Produk::query()
            ->whereIn('id', collect($keranjang)->pluck('produk_id')->all())
            ->get()
            ->keyBy('id');
        $error = null;
        $keranjang = collect($keranjang)->map(function (array $item) use ($produkMap, &$error) {
            $produk = $produkMap->get((int) $item['produk_id']);
            if (!$produk || $produk->tersedia !== true) {
                $error = "{$item['nama']} tidak tersedia lagi.";
                return $item;
            }
            if ((int) $item['jumlah'] > (int) $produk->stok) {
                $error = "Stok {$produk->nama} tersisa {$produk->stok}. Kurangi jumlah sebelum checkout.";
            }
            $item['nama'] = $produk->nama;
            $item['harga'] = (float) $produk->harga;
            $item['gambar'] = $produk->gambar;
            $item['stok'] = (int) $produk->stok;
            return $item;
        })->all();
        session()->put('keranjang', $keranjang);
        $total = collect($keranjang)->sum(fn (array $item) => (float) $item['harga'] * (int) $item['jumlah']);
        return view('checkout', compact('keranjang', 'total', 'error'));
    }

    public function proses(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:5000'],
        ]);
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('produk.index')->with('error', 'Keranjang kosong. Pilih produk terlebih dahulu.');
        }
        $produkMap = Produk::query()
            ->whereIn('id', collect($keranjang)->pluck('produk_id')->all())
            ->get()
            ->keyBy('id');
        foreach ($keranjang as $item) {
            $produk = $produkMap->get((int) $item['produk_id']);
            if (!$produk || $produk->tersedia !== true) {
                return back()->withInput()->with('error', "{$item['nama']} tidak tersedia lagi.");
            }
            if ((int) $item['jumlah'] > (int) $produk->stok) {
                return back()->withInput()->with('error', "Stok {$produk->nama} tersisa {$produk->stok}. Kurangi jumlah sebelum checkout.");
            }
        }
        $pItems = collect($keranjang)->map(fn (array $item) => [
            'produk_id' => (int) $item['produk_id'],
            'jumlah' => (int) $item['jumlah'],
        ])->all();
        try {
            $result = DB::selectOne(
                'select buat_pesanan(?, ?, ?, ?, ?::jsonb) as kode',
                [$data['nama'], $data['email'], $data['telepon'], $data['alamat'], json_encode($pItems, JSON_UNESCAPED_UNICODE)]
            );
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput()->with('error', 'Pesanan gagal dibuat. Periksa stok atau koneksi database lalu coba lagi.');
        }
        $kode = $result?->kode;
        if (!$kode) {
            return back()->withInput()->with('error', 'Pesanan berhasil diproses tetapi kode pesanan tidak diterima.');
        }
        session()->forget('keranjang');
        $this->sendOrderNotification($data, $kode);
        return redirect()->route('terima-kasih', ['kode' => $kode]);
    }

    protected function sendOrderNotification(array $data, string $kode): void
    {
        if (!config('services.emailjs.public_key') || !config('services.emailjs.service_id') || !config('services.emailjs.template_id')) {
            return;
        }
    }

    public function terimaKasih(string $kode): View
    {
        return view('terima-kasih', compact('kode'));
    }
}
