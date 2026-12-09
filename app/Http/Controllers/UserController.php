<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\Sopir;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. Dashboard & Pemantauan Antrean Real-Time
    public function dashboard()
    {
        $userId = Auth::id();

        // Nomor antrean yang sedang dipanggil/diproses pabrik hari ini
        $antreanSekarang = Pengiriman::whereDate('tanggal_pengiriman', today())
            ->whereIn('status', ['dipanggil', 'diproses'])
            ->orderBy('updated_at', 'desc')
            ->first();

        // Antrean aktif milik user yang sedang login
        $antreanSaya = Pengiriman::with('sopir')
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu', 'dipanggil', 'diproses'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Jumlah antrean yang masih menunggu di pabrik hari ini
        $totalMenunggu = Pengiriman::whereDate('tanggal_pengiriman', today())
            ->where('status', 'menunggu')
            ->count();

        return view('user.dashboard', compact('antreanSekarang', 'antreanSaya', 'totalMenunggu'));
    }

    // 2. Form Pendaftaran Pengiriman / Pengajuan Jemput
    public function createPengiriman()
    {
        return view('user.pengiriman.create');
    }

    // 3. Proses Simpan Pengiriman & Generate Nomor Antrian Otomatis
    public function storePengiriman(Request $request)
    {
        $request->validate([
            'tanggal_pengiriman' => 'required|date|after_or_equal:today',
            'perkiraan_berat' => 'required|integer|min:100',
            'lokasi_jemput' => 'required|string|max:255',
        ]);

        // Membuat nomor antrian otomatis berurutan per tanggal (A-001, A-002, dst.)
        $jumlahHariIni = Pengiriman::whereDate('tanggal_pengiriman', $request->tanggal_pengiriman)->count();
        $nomorAntrian = 'A-' . str_pad($jumlahHariIni + 1, 3, '0', STR_PAD_LEFT);

        Pengiriman::create([
            'nomor_antrian' => $nomorAntrian,
            'user_id' => Auth::id(),
            'tanggal_pengiriman' => $request->tanggal_pengiriman,
            'lokasi_jemput' => $request->lokasi_jemput,
            'perkiraan_berat' => $request->perkiraan_berat,
            'status' => 'menunggu',
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan berhasil masuk antrean! Nomor Antrian Anda: ' . $nomorAntrian);
    }

    // 4. Riwayat Pengiriman User
    public function riwayat()
    {
        $riwayats = Pengiriman::with('sopir')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.riwayat', compact('riwayats'));
    }

    // 5. Kirim Laporan / Kendala dari User ke Admin
    public function laporan()
    {
        $laporans = Laporan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.laporan', compact('laporans'));
    }

    public function storeLaporan(Request $request)
    {
        $request->validate([
            'subjek' => 'required|string|max:255',
            'isi_laporan' => 'required|string',
        ]);

        Laporan::create([
            'user_id' => Auth::id(),
            'subjek' => $request->subjek,
            'isi_laporan' => $request->isi_laporan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('user.laporan')
            ->with('success', 'Laporan Anda berhasil dikirim ke Admin pabrik!');
    }

    // 6. Halaman Profil User
    public function profil()
    {
        $user = Auth::user();
        return view('user.profil', compact('user'));
    }

    // 7. Menyimpan pembaruan nama, email, atau password user
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.profil')->with('success', 'Profil akun berhasil diperbarui!');
    }
}
