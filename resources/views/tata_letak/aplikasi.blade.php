<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Warkop Shedulur')</title>

    {{-- Bootstrap 5 CDN sebagai dasar/fallback --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font & Stylesheet Mantis Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('mantis/assets/fonts/inter/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('mantis/assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style-preset.css') }}">

    {{-- Alpine.js untuk komponen interaktif halaman --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Fallback struktur ala Mantis bila CSS lokal Mantis belum termuat */
        .mantis-shell {
            display: flex;
            min-height: 100vh;
            background-color: #f4f5f7;
        }
        .mantis-sidebar {
            width: 260px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #e6ebf1;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.2s ease, width 0.2s ease;
        }
        .mantis-shell.is-collapsed .mantis-sidebar {
            margin-left: -260px;
        }
        .mantis-main-wrap {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .mantis-topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #e6ebf1;
            padding: 0 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .mantis-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 1rem;
            border-radius: 0.375rem;
            color: #595959;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
        }
        .mantis-nav-link:hover {
            background-color: #f0f5ff;
            color: #1677ff;
        }
        .mantis-nav-link.active {
            background-color: #e6f4ff;
            color: #1677ff;
            font-weight: 600;
        }
        @media (max-width: 991.98px) {
            .mantis-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1040;
                margin-left: -260px;
            }
            .mantis-shell.is-mobile-open .mantis-sidebar {
                margin-left: 0;
            }
        }
    </style>
</head>
<body data-pc-preset="preset-1"
      data-pc-sidebar-caption="true"
      data-pc-direction="ltr"
      data-pc-theme="light">
@php
    $user = auth()->user();
    $menuAdmin = $user?->adalahAdmin()
        ? [
            ['admin.barang.index', 'Kelola Barang', 'ti-package'],
            ['admin.laporan', 'Laporan Penjualan', 'ti-report-analytics'],
            ['admin.akun.index', 'Akun Kasir', 'ti-users'],
        ]
        : [];

    $judulHalaman = match (true) {
        request()->routeIs('kasir.*') => 'Kasir',
        request()->routeIs('admin.barang.*') => 'Kelola Barang',
        request()->routeIs('admin.laporan*') => 'Laporan Penjualan',
        request()->routeIs('admin.akun.*') => 'Akun Kasir',
        default => 'Warkop Shedulur',
    };
@endphp

<div id="mantisShell" class="mantis-shell">
    {{-- Sidebar kiri ala Mantis --}}
    <aside class="pc-sidebar mantis-sidebar">
        <div class="px-4 py-3 border-bottom d-flex align-items-center gap-2" style="height: 60px;">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold"
                  style="width: 30px; height: 30px;">W</span>
            <span class="fw-bold text-dark fs-6">Warkop Shedulur</span>
            @if ($user?->adalahAdmin())
                <span class="badge bg-primary-subtle text-primary ms-auto">Admin</span>
            @endif
        </div>

        <div class="p-3 d-flex flex-column gap-1">
            @if (\Illuminate\Support\Facades\Route::has('kasir.index'))
                <a href="{{ route('kasir.index') }}"
                   class="mantis-nav-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                    <i class="ti ti-cashier fs-5"></i>
                    <span>Kasir</span>
                </a>
            @endif

            @if (!empty($menuAdmin))
                <div class="text-uppercase text-muted fw-semibold px-2 mt-3 mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                    Administrasi
                </div>

                @foreach ($menuAdmin as [$rute, $label, $ikon])
                    <a href="{{ route($rute) }}"
                       class="mantis-nav-link {{ request()->routeIs($rute) ? 'active' : '' }}">
                        <i class="ti {{ $ikon }} fs-5"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            @endif
        </div>
    </aside>

    {{-- Area kanan: Top Header + Konten Utama --}}
    <div class="mantis-main-wrap">
        <header class="pc-header mantis-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button"
                        id="btnToggleSidebar"
                        aria-label="Toggle menu"
                        class="btn btn-light btn-sm border-0 d-inline-flex align-items-center justify-content-center"
                        style="width: 34px; height: 34px;">
                    <i class="ti ti-menu-2 fs-5"></i>
                </button>
                <span class="fw-semibold text-dark">@yield('judul_topbar', $judulHalaman)</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold small"
                          style="width: 32px; height: 32px;">
                        {{ strtoupper(substr($user?->nama ?? 'U', 0, 1)) }}
                    </span>
                    <span class="small fw-semibold text-dark">{{ $user?->nama }}</span>
                </div>

                <form method="POST" action="{{ route('keluar') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                        <i class="ti ti-logout me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="pc-container flex-grow-1">
            <div class="pc-content p-4">
                @if (session('sukses'))
                    <div role="status" class="alert alert-success border-0 shadow-sm mb-4">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('isi')
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const shell = document.getElementById('mantisShell');
    const btn = document.getElementById('btnToggleSidebar');
    if (btn && shell) {
        btn.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                shell.classList.toggle('is-mobile-open');
            } else {
                shell.classList.toggle('is-collapsed');
            }
        });
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('mantis/assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/fonts/custom-font.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/feather.min.js') }}"></script>
</body>
</html>