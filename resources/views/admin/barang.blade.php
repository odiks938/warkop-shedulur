@extends('tata_letak.aplikasi')
@section('judul', 'Kelola Barang - KasirKu ')
@section('isi')


<div x-data="{ sedangMengubah: false, barangDiubah: {}, ubah(data) { this.barangDiubah = data; this.sedangMengubah = true; } }"
     class="d-flex flex-column gap-4">

    <style>
        .barang-overlay {
            position: fixed;
            inset: 0;
            background: rgba(11, 59, 56, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            overflow-y: auto;
        }
        .barang-overlay[style*="display: none"] {
            display: none !important;
        }
    </style>

    {{-- Ringkasan --}}
    <div class="row g-3">
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Jenis barang</div>
                    <div class="fs-3 fw-bold text-body mt-1">{{ $jumlahJenis }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Stok menipis</div>
                    <div class="fs-3 fw-bold text-warning-emphasis mt-1">{{ $barangMenipis->where('stok', '>', 0)->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Stok habis</div>
                    <div class="fs-3 fw-bold text-danger mt-1">{{ $barangMenipis->where('stok', 0)->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan stok menipis + isi ulang --}}
    @if ($barangMenipis->isNotEmpty())
        <div role="alert" class="alert alert-warning mb-0">
            <div class="fw-bold mb-2">Peringatan stok: {{ $barangMenipis->count() }} barang perlu diisi ulang</div>

            @foreach ($barangMenipis as $barang)
                <form method="POST"
                      action="{{ route('admin.barang.isi_ulang', $barang) }}"
                      class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-top border-warning-subtle pt-2 mt-2">
                    @csrf
                    @method('PATCH')
                    <div>
                        <span class="fw-semibold">{{ $barang->nama }}</span> &middot;
                        <span class="fw-bold {{ $barang->stok === 0 ? 'text-danger' : 'text-warning-emphasis' }}">
                            {{ $barang->stok === 0 ? 'Habis' : 'Sisa '.$barang->stok }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <label class="visually-hidden" for="jumlah-{{ $barang->id }}">Jumlah isi ulang</label>
                        <input id="jumlah-{{ $barang->id }}"
                               name="jumlah"
                               type="number"
                               min="1"
                               value="10"
                               class="form-control form-control-sm"
                               style="width: 84px;">
                        <button type="submit" class="btn btn-sm btn-primary fw-semibold text-nowrap">Isi ulang stok</button>
                    </div>
                </form>
            @endforeach
        </div>
    @endif

    {{-- Formulir tambah barang --}}
    <form method="POST" action="{{ route('admin.barang.simpan') }}" class="card border shadow-sm">
        <div class="card-body p-4 d-flex flex-column gap-3">
            @csrf
            <h2 class="h5 fw-bold mb-0">Tambah barang</h2>

            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="nama" class="form-label fw-semibold">Nama barang</label>
                    <input id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           placeholder="Contoh: Teh Botol"
                           class="form-control @error('nama') is-invalid @enderror">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-2">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <select id="kategori"
                            name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror">
                        @foreach ($daftarKategori as $kategori)
                            <option @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-2">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input id="harga"
                           name="harga"
                           type="number"
                           min="1"
                           value="{{ old('harga') }}"
                           required
                           placeholder="0"
                           class="form-control @error('harga') is-invalid @enderror">
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-2">
                    <label for="stok" class="form-label fw-semibold">Stok awal</label>
                    <input id="stok"
                           name="stok"
                           type="number"
                           min="0"
                           value="{{ old('stok') }}"
                           required
                           placeholder="0"
                           class="form-control @error('stok') is-invalid @enderror">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold">Tambah barang</button>
                </div>
            </div>
        </div>
    </form>

    {{-- Pencarian --}}
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input name="cari"
               value="{{ $kataCari }}"
               placeholder="Cari barang..."
               class="form-control flex-grow-1"
               style="min-width: 200px;">
        <select name="kategori"
                onchange="this.form.submit()"
                class="form-select"
                style="width: auto;">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $kategori)
                <option @selected($kategoriDipilih === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-primary fw-semibold px-4">Cari</button>
    </form>

    {{-- Tabel barang --}}
    <div class="card border shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 720px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3">Nama barang</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Stok</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarBarang as $barang)
                        <tr>
                            <td class="ps-4 py-3 fw-semibold">{{ $barang->nama }}</td>
                            <td class="py-3 text-secondary">{{ $barang->kategori }}</td>
                            <td class="py-3">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="py-3 fw-semibold {{ $barang->stok === 0 ? 'text-danger' : ($barang->menipis() ? 'text-warning-emphasis' : '') }}">
                                {{ $barang->stok === 0 ? 'Habis' : $barang->stok.($barang->menipis() ? ' (menipis)' : '') }}
                            </td>
                            <td class="pe-4 py-3">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <button type="button"
                                            @click="ubah({{ Js::from($barang->only(['id', 'nama', 'kategori', 'harga', 'stok'])) }})"
                                            class="btn btn-sm btn-outline-primary fw-semibold">Ubah</button>

                                    <form method="POST"
                                          action="{{ route('admin.barang.hapus', $barang) }}"
                                          class="m-0"
                                          onsubmit="return confirm('Hapus {{ e($barang->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-secondary">Belum ada barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jendela ubah barang --}}
    <div x-show="sedangMengubah"
         x-cloak
         class="barang-overlay"
         style="z-index: 1050; display: none;">
        <form method="POST"
              :action="'{{ url('/admin/barang') }}/' + barangDiubah.id"
              class="card w-100 shadow-lg border-0 rounded-4"
              style="max-width: 448px;">
            <div class="card-body p-4 d-flex flex-column gap-3">
                @csrf
                @method('PUT')
                <h2 class="h4 fw-bold mb-0">Ubah barang</h2>

                <div>
                    <label for="ubah-nama" class="form-label fw-semibold">Nama barang</label>
                    <input id="ubah-nama"
                           name="nama"
                           x-model="barangDiubah.nama"
                           required
                           class="form-control">
                </div>

                <div>
                    <label for="ubah-kategori" class="form-label fw-semibold">Kategori</label>
                    <select id="ubah-kategori"
                            name="kategori"
                            x-model="barangDiubah.kategori"
                            class="form-select">
                        @foreach ($daftarKategori as $kategori)
                            <option>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <label for="ubah-harga" class="form-label fw-semibold">Harga (Rp)</label>
                        <input id="ubah-harga"
                               name="harga"
                               type="number"
                               min="1"
                               x-model="barangDiubah.harga"
                               required
                               class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="ubah-stok" class="form-label fw-semibold">Stok</label>
                        <input id="ubah-stok"
                               name="stok"
                               type="number"
                               min="0"
                               x-model="barangDiubah.stok"
                               required
                               class="form-control">
                    </div>
                </div>

                <div class="d-flex gap-2 pt-2">
                    <button type="button"
                            @click="sedangMengubah = false"
                            class="btn btn-outline-secondary flex-fill fw-semibold py-2">Batal</button>
                    <button type="submit"
                            class="btn btn-primary flex-grow-1 fw-semibold py-2">Simpan perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection