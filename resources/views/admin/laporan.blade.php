@extends('tata_letak.aplikasi')
@section('judul', 'Laporan Penjualan - KasirKu POS')
@section('judul_topbar', 'Laporan Penjualan')
@section('isi')

@php
    // Format angka menjadi rupiah
    $rupiah = function ($angka) {
        return 'Rp ' . number_format($angka ?? 0, 0, ',', '.');
    };

    // Pilihan laporan
    $pilihanMode = [
        'harian' => 'Harian',
        'bulanan' => 'Bulanan',
        'tahunan' => 'Tahunan'
    ];

    // Peta nama barang berdasarkan ID (fallback bila relasi barang tidak di-load)
    $petaNamaBarang = isset($daftarBarang)
        ? collect($daftarBarang)->pluck('nama', 'id')
        : \App\Models\Barang::pluck('nama', 'id');

    // Peta nama pengguna dari tabel pengguna berdasarkan ID
    $petaNamaPengguna = \Illuminate\Support\Facades\Schema::hasTable('pengguna')
        ? \Illuminate\Support\Facades\DB::table('pengguna')->pluck('nama', 'id')
        : collect();
@endphp

<div class="d-flex flex-column gap-4">

    {{-- FILTER LAPORAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="GET"
                  action="{{ route('admin.laporan') }}"
                  class="d-flex flex-wrap align-items-end gap-3">

                <div>
                    <label class="form-label fw-semibold small text-muted text-uppercase mb-2">
                        Lihat Laporan
                    </label>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($pilihanMode as $kunci => $nama)
                            <a href="{{ route('admin.laporan', ['mode' => $kunci]) }}"
                               class="btn btn-sm fw-semibold px-3 py-2 {{ $mode == $kunci ? 'btn-primary' : 'btn-outline-primary' }}">
                                {{ $nama }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <input type="hidden" name="mode" value="{{ $mode }}">

                {{-- FILTER HARIAN --}}
                @if ($mode == 'harian')
                    <div>
                        <label for="tanggal" class="form-label fw-semibold small text-muted text-uppercase mb-2">
                            Pilih Tanggal
                        </label>
                        <input type="date"
                               id="tanggal"
                               name="tanggal"
                               value="{{ $acuan->format('Y-m-d') }}"
                               max="{{ now()->format('Y-m-d') }}"
                               onchange="this.form.submit()"
                               class="form-control">
                    </div>

                {{-- FILTER BULANAN --}}
                @elseif ($mode == 'bulanan')
                    <div>
                        <label for="bulan" class="form-label fw-semibold small text-muted text-uppercase mb-2">
                            Pilih Bulan
                        </label>
                        <input type="month"
                               id="bulan"
                               name="bulan"
                               value="{{ $acuan->format('Y-m') }}"
                               max="{{ now()->format('Y-m') }}"
                               onchange="this.form.submit()"
                               class="form-control">
                    </div>

                {{-- FILTER TAHUNAN --}}
                @else
                    <div>
                        <label for="tahun" class="form-label fw-semibold small text-muted text-uppercase mb-2">
                            Pilih Tahun
                        </label>
                        <select id="tahun"
                                name="tahun"
                                onchange="this.form.submit()"
                                class="form-select">
                            @foreach ($daftarTahun as $tahun)
                                <option value="{{ $tahun }}"
                                        @selected((int) $acuan->format('Y') == (int) $tahun)>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <noscript>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        Tampilkan
                    </button>
                </noscript>

                <div class="ms-auto text-end">
                    <div class="small text-muted fw-medium mb-1">Periode Aktif</div>
                    <div class="fs-5 fw-bold text-primary">
                        {{ $labelPeriode }}
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="small fw-medium text-muted mb-2">Total Penjualan</p>
                    <h2 class="h4 fw-bold text-primary mb-0">
                        {{ $rupiah($ringkasan['total']) }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="small fw-medium text-muted mb-2">Jumlah Transaksi</p>
                    <h2 class="h4 fw-bold text-dark mb-0">
                        {{ $ringkasan['transaksi'] }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="small fw-medium text-muted mb-2">Barang Terjual</p>
                    <h2 class="h4 fw-bold text-dark mb-0">
                        {{ $ringkasan['barang'] }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="small fw-medium text-muted mb-2">Rata-rata per Transaksi</p>
                    <h2 class="h4 fw-bold text-dark mb-0">
                        {{ $rupiah($ringkasan['rata_rata']) }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="card border-0 shadow-sm">
        @if ($mode == 'harian')
            {{-- TABEL TRANSAKSI HARIAN --}}
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h2 class="h5 fw-bold mb-0">Transaksi {{ $labelPeriode }}</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 880px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase text-muted fw-semibold">No</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Waktu</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Nama Kasir</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Barang ID</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Jumlah Barang</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Barang yang Dipesan</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold text-end">Total</th>
                            <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTransaksi as $t)
                            @php
                                $idPenggunaTransaksi = $t->pengguna_id
                                    ?? $t->kasir_id
                                    ?? $t->user_id
                                    ?? \Illuminate\Support\Facades\Cache::get('transaksi_kasir_id_' . $t->id);

                                $namaKasir = ($idPenggunaTransaksi ? ($petaNamaPengguna[$idPenggunaTransaksi] ?? null) : null)
                                    ?? $t->pengguna?->nama
                                    ?? $t->kasir?->nama
                                    ?? $t->kasir?->name
                                    ?? $t->kasir?->username
                                    ?? $t->user?->nama
                                    ?? $t->user?->name
                                    ?? $t->nama_kasir
                                    ?? '-';

                                $rincianItem = [];
                                $dariCache = \Illuminate\Support\Facades\Cache::get('transaksi_rincian_' . $t->id);
                                if (is_array($dariCache) && !empty($dariCache)) {
                                    $rincianItem = $dariCache;
                                }

                                $itemsDetail = collect();
                                if ($t->relationLoaded('detail') && $t->detail->isNotEmpty()) {
                                    $itemsDetail = $t->detail;
                                } elseif ($t->relationLoaded('detailTransaksi') && $t->detailTransaksi->isNotEmpty()) {
                                    $itemsDetail = $t->detailTransaksi;
                                }

                                if (!empty($rincianItem)) {
                                    $daftarBarangId = collect($rincianItem)
                                        ->map(fn ($d) => $d['id'] ?? $d['barang_id'] ?? null)
                                        ->filter()
                                        ->unique()
                                        ->implode(', ');

                                    $barangDipesan = collect($rincianItem)
                                        ->map(function ($d) use ($petaNamaBarang) {
                                            $idBrg = $d['id'] ?? $d['barang_id'] ?? null;
                                            $namaBarang = $d['nama']
                                                ?? $d['nama_barang']
                                                ?? ($idBrg ? ($petaNamaBarang[$idBrg] ?? 'Barang #' . $idBrg) : 'Barang');
                                            $qty = (int) ($d['jumlah'] ?? 1);
                                            return $namaBarang . ' (x' . $qty . ')';
                                        })
                                        ->implode(', ');

                                    $jumlahBarangTampil = (int) ($t->jumlah_barang ?? collect($rincianItem)->sum('jumlah'));
                                } elseif ($itemsDetail->isNotEmpty()) {
                                    $daftarBarangId = $itemsDetail
                                        ->map(fn ($d) => $d->barang_id ?? optional($d->barang)->id)
                                        ->filter()
                                        ->unique()
                                        ->implode(', ');

                                    $barangDipesan = $itemsDetail
                                        ->map(function ($d) use ($petaNamaBarang) {
                                            $idBrg = $d->barang_id ?? optional($d->barang)->id;
                                            $namaBarang = $d->nama_barang
                                                ?? optional($d->barang)->nama
                                                ?? ($idBrg ? ($petaNamaBarang[$idBrg] ?? 'Barang #' . $idBrg) : 'Barang');
                                            $qty = (int) ($d->jumlah ?? 1);
                                            return $namaBarang . ' (x' . $qty . ')';
                                        })
                                        ->implode(', ');

                                    $jumlahBarangTampil = (int) ($t->jumlah_barang ?? $itemsDetail->sum('jumlah'));
                                } else {
                                    $barangIdTunggal = $t->barang_id ?? optional($t->barang)->id;
                                    $daftarBarangId = $barangIdTunggal ?: '-';

                                    $namaBarangTunggal = optional($t->barang)->nama
                                        ?? $t->nama_barang
                                        ?? ($barangIdTunggal ? ($petaNamaBarang[$barangIdTunggal] ?? 'Barang #' . $barangIdTunggal) : '-');

                                    $jumlahBarangTampil = (int) ($t->jumlah_barang ?? 0);
                                    $barangDipesan = $namaBarangTunggal . ($jumlahBarangTampil > 0 ? ' (x' . $jumlahBarangTampil . ')' : '');
                                }
                            @endphp

                            <tr>
                                <td class="ps-4 py-3 fw-semibold">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-3 text-nowrap">
                                    {{ $t->created_at?->format('H:i') ?? now()->format('H:i') }}
                                </td>
                                <td class="py-3 fw-medium">
                                    {{ $namaKasir }}
                                </td>
                                <td class="py-3 text-muted">
                                    {{ $daftarBarangId }}
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        {{ $jumlahBarangTampil }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    {{ $barangDipesan }}
                                </td>
                                <td class="py-3 text-end fw-bold text-primary text-nowrap">
                                    {{ $rupiah($t->total) }}
                                </td>
                                <td class="pe-4 py-3 text-nowrap">
                                    <a href="{{ route('kasir.struk', $t) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary fw-semibold">
                                        Lihat Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-5 text-center text-muted">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            {{-- TABEL RINGKASAN BULANAN DAN TAHUNAN --}}
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h2 class="h5 fw-bold mb-0">
                    Ringkasan {{ $mode == 'bulanan' ? 'Harian' : 'Bulanan' }} {{ $labelPeriode }}
                </h2>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 640px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase text-muted fw-semibold">
                                {{ $mode == 'bulanan' ? 'Tanggal' : 'Bulan' }}
                            </th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Transaksi</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold">Barang</th>
                            <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold text-end">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $adaData = false;
                        @endphp

                        @foreach ($baris as $b)
                            @if ($b['transaksi'] > 0)
                                @php
                                    $adaData = true;
                                @endphp

                                <tr>
                                    <td class="ps-4 py-3 fw-semibold">
                                        {{ $b['label'] }}
                                    </td>
                                    <td class="py-3">
                                        {{ $b['transaksi'] }}
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border fw-semibold">
                                            {{ $b['barang'] }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-end fw-bold text-primary">
                                        {{ $rupiah($b['total']) }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach

                        @unless ($adaData)
                            <tr>
                                <td colspan="4" class="py-5 text-center text-muted">
                                    Belum ada penjualan pada periode ini.
                                </td>
                            </tr>
                        @endunless
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@endsection