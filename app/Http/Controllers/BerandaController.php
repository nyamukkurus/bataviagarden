<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        return view('beranda');
    }

    public function kontak(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        try {
            PesanKontak::create($data);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput()->with('error', 'Pesan belum dapat dikirim. Periksa koneksi database lalu coba lagi.');
        }

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih!');
    }
}
