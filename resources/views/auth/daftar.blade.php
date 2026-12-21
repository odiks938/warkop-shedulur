@extends('tata_letak.tamu')
@section('judul', 'Daftar Akun - KasirKu POS')

@section('isi')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Daftar akun</h1>
        <p class="text-secondary mb-0">Buat akun kasir baru. Akun aktif setelah disetujui admin.</p>
    </div>

    <form method="POST" action="{{ route('daftar.proses') }}">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama lengkap</label>
            <input id="nama"
                   name="nama"
                   type="text"
                   value="{{ old('nama') }}"
                   required
                   placeholder="Nama Anda"
                   class="form-control @error('nama') is-invalid @enderror">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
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

        <div class="mb-3">
            <label for="kata_sandi" class="form-label">Kata sandi</label>
            <input id="kata_sandi"
                   name="kata_sandi"
                   type="password"
                   required
                   placeholder="Minimal 8 karakter"
                   class="form-control @error('kata_sandi') is-invalid @enderror">
            @error('kata_sandi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="kata_sandi_confirmation" class="form-label">Konfirmasi kata sandi</label>
            <input id="kata_sandi_confirmation"
                   name="kata_sandi_confirmation"
                   type="password"
                   required
                   placeholder="Ulangi kata sandi"
                   class="form-control @error('kata_sandi_confirmation') is-invalid @enderror">
            @error('kata_sandi_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Daftar akun</button>
    </form>

    <p class="text-center text-secondary mt-3 mb-0">
        Sudah punya akun? <a href="{{ route('masuk') }}" class="text-decoration-none">Masuk</a>
    </p>
@endsection