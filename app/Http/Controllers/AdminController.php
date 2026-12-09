<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sopir;
use App\Models\Pengiriman;
use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. Dashboard Ringkasan Antrian
    public function dashboard()
    {
        $totalAntrian      = Pengiriman::whereDate('tanggal_pengiriman', today())->count();
        $sedangMenunggu    = Pengiriman::where('status', 'menunggu')->count();
        $pengirimanSelesai = Pengiriman::where('status', 'selesai')->count();
        $antreanAktif      = Pengiriman::whereIn('status', ['menunggu', 'dipanggil', 'diproses'])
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
            'nama_sopir'      => 'required|string|max:255',
            'no_hp'           => 'required|string|max:20',
            'no_polisi'       => 'required|string|max:20',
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
            ->orderBy('created_at', 'asc')
            ->get();

        $sopirs = Sopir::all();

        return view('admin.antrean.index', compact('antreans', 'sopirs'));
    }

    public function assignSopir(Request $request, $id)
    {
        $request->validate([
            'sopir_id' => 'required|exists:sopirs,id',
        ]);

        $sopir = Sopir::findOrFail($request->sopir_id);
        $pengiriman = Pengiriman::findOrFail($id);

        $pengiriman->update([
            'sopir_id'        => $sopir->id,
            'nama_sopir'      => $sopir->nama_sopir,
            'no_polisi'       => $sopir->no_polisi,
            'jenis_kendaraan' => $sopir->jenis_kendaraan,
        ]);

        return redirect()->back()->with('success', 'Sopir ' . $sopir->nama_sopir . ' berhasil ditugaskan untuk antrean ' . $pengiriman->nomor_antrian);
    }

    public function updateStatusAntrean(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dipanggil,diproses,selesai',
        ]);

        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status antrean ' . $pengiriman->nomor_antrian . ' berhasil diubah menjadi ' . ucfirst($request->status));
    }

    // 5. Kelola Data Penimbangan TBS
    public function penimbanganIndex()
    {
        $penimbangans = Pengiriman::with('user')
            ->where('status', 'diproses')
            ->orderBy('updated_at', 'asc')
            ->get();

        return view('admin.penimbangan.index', compact('penimbangans'));
    }

    public function penimbanganStore(Request $request, $id)
    {
        $request->validate([
            'berat_bersih' => 'required|numeric|min:1',
        ]);

        $pengiriman = Pengiriman::findOrFail($id);

        $pengiriman->update([
            'berat_bersih' => $request->berat_bersih,
            'status'       => 'selesai',
        ]);

        return redirect()->route('admin.penimbangan.index')
            ->with('success', 'Data penimbangan antrean ' . $pengiriman->nomor_antrian . ' berhasil disimpan! Berat Bersih TBS: ' . number_format($request->berat_bersih, 0, ',', '.') . ' Kg.');
    }

    // 6. Riwayat Pengiriman Selesai & Tempat Sampah (Soft Deletes)
    public function riwayatIndex()
    {
        $riwayats = Pengiriman::with('user')
            ->where('status', 'selesai')
            ->orderBy('updated_at', 'desc')
            ->get();

        $jumlahSampah = Pengiriman::onlyTrashed()->count();

        return view('admin.riwayat.index', compact('riwayats', 'jumlahSampah'));
    }

    public function riwayatDestroy($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->delete();

        return redirect()->route('admin.riwayat.index')
            ->with('success', 'Data riwayat ' . $pengiriman->nomor_antrian . ' dipindahkan ke Tempat Sampah.');
    }

    public function riwayatTrash()
    {
        $sampahs = Pengiriman::onlyTrashed()
            ->with('user')
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('admin.riwayat.trash', compact('sampahs'));
    }

    public function riwayatRestore($id)
    {
        $pengiriman = Pengiriman::onlyTrashed()->findOrFail($id);
        $pengiriman->restore();

        return redirect()->route('admin.riwayat.trash')
            ->with('success', 'Data riwayat ' . $pengiriman->nomor_antrian . ' berhasil dipulihkan!');
    }

    public function riwayatForceDelete($id)
    {
        $pengiriman = Pengiriman::onlyTrashed()->findOrFail($id);
        $pengiriman->forceDelete();

        return redirect()->route('admin.riwayat.trash')
            ->with('success', 'Data riwayat ' . $pengiriman->nomor_antrian . ' berhasil dihapus permanen.');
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

        $totalKendaraan   = $laporans->count();
        $totalBeratBersih = $laporans->sum('berat_bersih');

        return view('admin.laporan.index', compact(
            'laporans', 'tglMulai', 'tglSelesai', 'totalKendaraan', 'totalBeratBersih'
        ));
    }

    // 8. Kotak Masuk Laporan / Keluhan dari User (Pemasok)
    public function keluhanIndex()
    {
        $keluhans = Laporan::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.keluhan.index', compact('keluhans'));
    }

    public function keluhanBalas(Request $request, $id)
    {
        $request->validate([
            'balasan_admin' => 'required|string',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update([
            'balasan_admin' => $request->balasan_admin,
            'status'        => 'dibalas',
        ]);

        return redirect()->route('admin.keluhan.index')
            ->with('success', 'Balasan berhasil dikirim ke pemasok ' . ($laporan->user->name ?? ''));
    }
}
