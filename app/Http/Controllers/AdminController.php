<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sopir;
use App\Models\Pengiriman;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. Dashboard Ringkasan Antrian
    public function dashboard()
    {
        $totalAntrian     = Pengiriman::whereDate('tanggal_pengiriman', today())->count();
        $sedangMenunggu   = Pengiriman::where('status', 'menunggu')->count();
        $pengirimanSelesai = Pengiriman::where('status', 'selesai')->count();
        $antreanAktif     = Pengiriman::whereIn('status', ['menunggu', 'dipanggil', 'diproses'])
                                ->orderBy('id', 'asc')
                                ->get();

        return view('admin.dashboard', compact(
            'totalAntrian', 'sedangMenunggu', 'pengirimanSelesai', 'antreanAktif'
        ));
    }

    // 2. Kelola Akun User
    public function usersIndex()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function usersDestroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus akun sendiri.']);
        }
        $user->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    // 3. Kelola Data Sopir & Kendaraan
    public function sopirIndex()
    {
        $sopirs = Sopir::latest()->get();
        return view('admin.sopir.index', compact('sopirs'));
    }

    public function sopirStore(Request $request)
{
    $request->validate([
        'nama_sopir' => 'required|string|max:255',
        'no_hp' => 'required|string|max:20',
        'no_polisi' => 'required|string|max:20',
        'jenis_kendaraan' => 'required|string|max:100',
    ]);

    Sopir::create($request->all());

    return redirect()->route('admin.sopir.index')->with('success', 'Data sopir berhasil ditambahkan!');
}


    public function sopirUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_sopir'      => 'required|string|max:255',
            'no_hp'           => 'nullable|string|max:20',
            'no_polisi'       => 'required|string|max:20',
            'jenis_kendaraan' => 'required|string|max:100',
        ]);

        $sopir = Sopir::findOrFail($id);
        $sopir->update($request->all());
        return back()->with('success', 'Data sopir berhasil diperbarui.');
    }

    public function sopirDestroy($id)
    {
        Sopir::findOrFail($id)->delete();
        return back()->with('success', 'Data sopir berhasil dihapus.');
    }
        // 4. Kelola Antrean (Status: menunggu, dipanggil, diproses)
    public function antreanIndex()
    {
        $antreans = Pengiriman::with('user')
            ->whereIn('status', ['menunggu', 'dipanggil', 'diproses'])
            ->orderBy('tanggal_pengiriman', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.antrean.index', compact('antreans'));
    }

    public function antreanUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dipanggil,diproses,selesai',
        ]);

        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->update(['status' => $request->status]);

        return back()->with('success', "Status antrean {$pengiriman->nomor_antrian} diubah menjadi " . strtoupper($request->status) . ".");
    }

    // 5. Kelola Data Penimbangan (Hitung Berat Bersih TBS)
    public function penimbanganIndex()
    {
        $pengirimans = Pengiriman::with('user')
            ->whereIn('status', ['dipanggil', 'diproses', 'selesai'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.penimbangan.index', compact('pengirimans'));
    }

    public function penimbanganStore(Request $request, $id)
    {
        $request->validate([
            'berat_bermuatan' => 'required|numeric|min:1',
            'berat_kosong'    => 'required|numeric|min:0|lt:berat_bermuatan',
        ], [
            'berat_kosong.lt' => 'Berat kendaraan kosong harus lebih kecil dari berat bermuatan.',
        ]);

        $pengiriman  = Pengiriman::findOrFail($id);
        $beratBersih = $request->berat_bermuatan - $request->berat_kosong;

        $pengiriman->update([
            'berat_bermuatan' => $request->berat_bermuatan,
            'berat_kosong'    => $request->berat_kosong,
            'berat_bersih'    => $beratBersih,
            'status'          => 'selesai', // Otomatis selesai setelah ditimbang
        ]);

        return back()->with('success', "Penimbangan {$pengiriman->nomor_antrian} tersimpan. Berat bersih TBS: " . number_format($beratBersih, 0, ',', '.') . " Kg.");
    }

    // 6. Riwayat Pengiriman (Yang Sudah Selesai)
    public function riwayatIndex()
    {
        $riwayats = Pengiriman::with('user')
            ->where('status', 'selesai')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.riwayat.index', compact('riwayats'));
    }

    // 7. Laporan Pengiriman (Filter Periode Tanggal)
    public function laporanIndex(Request $request)
    {
        $tglMulai   = $request->input('tgl_mulai', now()->startOfMonth()->toDateString());
        $tglSelesai = $request->input('tgl_selesai', now()->toDateString());

        $laporans = Pengiriman::with('user')
            ->where('status', 'selesai')
            ->whereBetween('tanggal_pengiriman', [$tglMulai, $tglSelesai])
            ->orderBy('tanggal_pengiriman', 'asc')
            ->get();

        $totalKendaraan  = $laporans->count();
        $totalBeratBersih = $laporans->sum('berat_bersih');

        return view('admin.laporan.index', compact(
            'laporans', 'tglMulai', 'tglSelesai', 'totalKendaraan', 'totalBeratBersih'
        ));
    }
}