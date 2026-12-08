@extends('layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Kelola Data Penimbangan TBS</h3>
            <p class="text-muted small mb-0">Catat berat kendaraan bermuatan (Bruto) dan berat kosong (Tarra) untuk menghitung berat bersih (Netto) TBS.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Pemasok</th>
                        <th>Sopir & No. Polisi</th>
                        <th>Berat Bermuatan (Kg)</th>
                        <th>Berat Kosong (Kg)</th>
                        <th>Berat Bersih TBS (Kg)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengirimans as $item)
                    <tr>
                        <form action="{{ route('admin.penimbangan.store', $item->id) }}" method="POST">
                            @csrf
                            <td>
                                <span class="badge bg-dark fs-6">{{ $item->nomor_antrian }}</span><br>
                                <small class="text-muted">{{ $item->tanggal_pengiriman }}</small>
                            </td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $item->nama_sopir }}</strong><br>
                                <small class="text-muted">{{ $item->no_polisi }} ({{ $item->jenis_kendaraan }})</small>
                            </td>
                            <td style="width: 170px;">
                                <input type="number" step="0.01" name="berat_bermuatan"
                                       class="form-control form-control-sm input-bruto"
                                       data-id="{{ $item->id }}"
                                       value="{{ $item->berat_bermuatan }}"
                                       placeholder="Contoh: 8500" required>
                            </td>
                            <td style="width: 170px;">
                                <input type="number" step="0.01" name="berat_kosong"
                                       class="form-control form-control-sm input-tarra"
                                       data-id="{{ $item->id }}"
                                       value="{{ $item->berat_kosong }}"
                                       placeholder="Contoh: 3200" required>
                            </td>
                            <td>
                                <span id="netto-{{ $item->id }}" class="fw-bold text-success fs-6">
                                    {{ $item->berat_bersih ? number_format($item->berat_bersih, 0, ',', '.') . ' Kg' : '0 Kg' }}
                                </span>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-sm btn-success fw-semibold">
                                    <i class="fa-solid fa-scale-balanced me-1"></i> Simpan
                                </button>
                            </td>
                        </form>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada kendaraan yang berstatus <strong>Dipanggil</strong> atau <strong>Diproses</strong> untuk ditimbang.<br>
                            <small>Silakan panggil antrean terlebih dahulu di menu <strong>Antrean</strong>.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script Hitung Otomatis Berat Bersih (Bruto - Tarra) Saat Admin Mengetik -->
<script>
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-bruto') || e.target.classList.contains('input-tarra')) {
            const id = e.target.getAttribute('data-id');
            const bruto = parseFloat(document.querySelector(`.input-bruto[data-id="${id}"]`).value) || 0;
            const tarra = parseFloat(document.querySelector(`.input-tarra[data-id="${id}"]`).value) || 0;
            const netto = bruto - tarra;

            const labelNetto = document.getElementById(`netto-${id}`);
            if (netto > 0) {
                labelNetto.textContent = netto.toLocaleString('id-ID') + ' Kg';
                labelNetto.className = 'fw-bold text-success fs-6';
            } else {
                labelNetto.textContent = '0 Kg';
                labelNetto.className = 'fw-bold text-danger fs-6';
            }
        }
    });
</script>
@endsection
