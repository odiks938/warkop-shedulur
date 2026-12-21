@extends('tata_letak.tamu')
@section('judul', 'Masuk - KasirKu POS')

@section('isi')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Masuk</h1>
        <p class="text-muted small mb-0">Gunakan akun Anda untuk mulai berjualan.</p>
    </div>

    @if (session('menunggu_konfirmasi'))
        <div role="alert" class="alert alert-warning border-0">
            <div class="fw-bold mb-1">Menunggu Konfirmasi Admin</div>
            {{ session('menunggu_konfirmasi') }}
        </div>
    @endif

    @if (session('status'))
        <div role="status" class="alert alert-success border-0">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('masuk.proses') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   placeholder="masukan email"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="kata_sandi" class="form-label fw-semibold">Kata sandi</label>
            <input id="kata_sandi"
                   name="kata_sandi"
                   type="password"
                   required
                   placeholder="masukan katasandi"
                   class="form-control @error('kata_sandi') is-invalid @enderror">
            @error('kata_sandi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check mb-0">
                <input id="ingat"
                       type="checkbox"
                       name="ingat"
                       value="1"
                       class="form-check-input">
                <label for="ingat" class="form-check-label small text-muted">Ingat saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Belum punya akun? <a href="{{ route('daftar') }}" class="link-primary fw-semibold text-decoration-none">Daftar akun</a>
    </p>
@endsection