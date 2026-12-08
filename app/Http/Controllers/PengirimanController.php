<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function create()
    {
        $pengirimanAktif = Pengiriman::latest()->first();

        return view('antrean.create', compact('pengirimanAktif'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sopir' => 'required|string|max:120',
            'no_polisi' => 'required|string|max:30',
            'jenis_kendaraan' => 'required|string|max:50',
            'perkiraan_berat' => 'required|numeric|min:0.5|max:100',
        ]);

        $urutanBerikutnya = Pengiriman::count() + 1;
        $nomorAntrean = 'A-' . str_pad($urutanBerikutnya, 3, '0', STR_PAD_LEFT);

        Pengiriman::create([
            'nomor_antrean' => $nomorAntrean,
            'nama_sopir' => $validated['nama_sopir'],
            'no_polisi' => strtoupper($validated['no_polisi']),
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'perkiraan_berat' => $validated['perkiraan_berat'],
            'status' => 'terdaftar',
        ]);

        return redirect()
            ->route('pengiriman.create')
            ->with('success', 'Pendaftaran berhasil! Nomor antrean kamu: ' . $nomorAntrean);
    }
}