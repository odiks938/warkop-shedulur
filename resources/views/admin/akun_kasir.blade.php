@extends('tata_letak.aplikasi')
@section('judul', 'Akun Kasir - KasirKu POS')
@section('isi')


<div class="d-flex flex-column gap-4">

    {{-- Pesan sukses / sandi sementara / error validasi --}}
    @if (session('sukses'))
        <div role="status" class="alert alert-success fw-medium mb-0">
            {{ session('sukses') }}
        </div>
    @endif

    @if (session('sandi_sementara'))
        <div role="alert" class="alert alert-warning mb-0">
            <div class="fw-semibold">{{ session('sandi_sementara') }}</div>
            <div class="small">Catat kata sandi sementara ini sekarang karena tidak akan ditampilkan lagi.</div>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="alert alert-danger mb-0">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row g-3">
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Total akun kasir</div>
                    <div class="fs-3 fw-bold text-body mt-1">{{ $daftarKasir->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Aktif</div>
                    <div class="fs-3 fw-bold text-success mt-1">{{ $daftarKasir->where('status', true)->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border shadow-sm h-100">
                <div class="card-body py-3 px-4">
                    <div class="small text-secondary">Nonaktif</div>
                    <div class="fs-3 fw-bold text-danger mt-1">{{ $daftarKasir->where('status', false)->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulir tambah akun --}}
    <form method="POST" action="{{ route('admin.akun.simpan') }}" class="card border shadow-sm">
        <div class="card-body p-4 d-flex flex-column gap-3">
            @csrf
            <h2 class="h5 fw-bold mb-0">Tambah akun kasir</h2>

            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="nama" class="form-label fw-semibold">Nama lengkap</label>
                    <input id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           placeholder="Nama kasir"
                           class="form-control @error('nama') is-invalid @enderror">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="kasir@tokoanda.com"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-2">
                    <label for="kata_sandi" class="form-label fw-semibold">Kata sandi sementara</label>
                    <input id="kata_sandi"
                           name="kata_sandi"
                           type="password"
                           required
                           minlength="8"
                           placeholder="Min. 8 karakter"
                           class="form-control @error('kata_sandi') is-invalid @enderror">
                    @error('kata_sandi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold">Buat akun</button>
                </div>
            </div>
        </div>
    </form>

    {{-- Tabel akun --}}
    <div class="card border shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 720px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3">Nama</th>
                        <th class="py-3">Email</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarKasir as $kasir)
                        <tr>
                            <td class="ps-4 py-3 fw-semibold">{{ $kasir->nama }}</td>
                            <td class="py-3 text-secondary">{{ $kasir->email }}</td>
                            <td class="py-3 text-center">
                                <span class="badge rounded-pill px-3 py-2 {{ $kasir->status ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $kasir->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="pe-4 py-3">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <form method="POST" action="{{ route('admin.akun.status', $kasir) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap fw-semibold">
                                            {{ $kasir->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.akun.reset', $kasir) }}"
                                          class="m-0"
                                          onsubmit="return confirm('Buat kata sandi sementara baru untuk {{ e($kasir->nama) }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap fw-semibold">
                                            Reset sandi
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.akun.hapus', $kasir) }}"
                                          class="m-0"
                                          onsubmit="return confirm('Hapus akun {{ e($kasir->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap fw-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-center text-secondary">Belum ada akun kasir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection