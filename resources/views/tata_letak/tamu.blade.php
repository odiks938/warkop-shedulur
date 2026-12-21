<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'KasirKu POS')</title>

    {{-- Bootstrap 5 CDN sebagai dasar/fallback agar style tetap jalan meski aset lokal belum ada --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font & Stylesheet Mantis Bootstrap (sesuaikan path jika file berada di folder lain) --}}
    <link rel="stylesheet" href="{{ asset('mantis/assets/fonts/inter/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('mantis/assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style-preset.css') }}">

    <style>
        body {
            background-color: #f4f6f9;
        }
    </style>
</head>
<body data-pc-preset="preset-1"
      data-pc-direction="ltr"
      data-pc-theme="light"
      class="text-dark min-vh-100 d-flex align-items-center justify-content-center p-4">
<div class="w-100" style="max-width: 440px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-sm-5">
            @if (session('sukses'))
                <div role="status" class="alert alert-success border-0">
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="alert alert-danger border-0">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('isi')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('mantis/assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('mantis/assets/js/fonts/custom-font.js') }}"></script>
<script src="{{ asset('mantis/assets/js/pcoded.js') }}"></script>
<script src="{{ asset('mantis/assets/js/plugins/feather.min.js') }}"></script>
</body>
</html>