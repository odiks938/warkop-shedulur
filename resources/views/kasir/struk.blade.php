<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ $transaksi->id }}</title>

    {{-- Bootstrap 5 CDN sebagai dasar/fallback agar style tetap aktif --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font & Stylesheet Mantis Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('mantis/assets/fonts/inter/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('mantis/assets/css/style-preset.css') }}">

    <style>
        body {
            background-color: #f4f5f7;
            color: #1f2937;
            padding: 1rem;
            margin: 0;
        }
        .struk {
            max-width: 320px;
            width: 100%;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1rem;
            font-size: 0.875rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .struk-baris {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 0.5rem;
            margin: 0.25rem 0;
        }
        .struk-nominal {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .garis {
            border-top: 1px dashed #cbd5e1;
            margin: 0.5rem 0;
        }
        @media print {
            body {
                padding: 0 !important;
                background: #ffffff !important;
            }
            .struk {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0.25rem !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>
<body data-pc-preset="preset-1"
      data-pc-direction="ltr"
      data-pc-theme="light">
    @php
        $tanggalTransaksi = ($transaksi->created_at ?? now())->locale('id');
        $detailRelasi = $transaksi->relationLoaded('detail') ? $transaksi->detail : collect();
        $listItem = $itemDariUrl ?? [];
    @endphp

    <div class="struk">
        <div class="text-center">
            <div class="fs-6 fw-bold text-dark mb-1">Warkop Shedulur</div>
            <div class="text-muted">Struk Pembayaran Tunai</div>
            <div class="text-muted">{{ $tanggalTransaksi->translatedFormat('d M Y H:i') }}</div>
        </div>

        <div class="garis"></div>

        <div class="struk-baris">
            <span class="text-muted">No. Transaksi</span>
            <span class="fw-semibold text-dark struk-nominal">#{{ $transaksi->id }}</span>
        </div>

        <div class="garis"></div>

        @if (!empty($listItem))
            @foreach ($listItem as $item)
                <div class="struk-baris">
                    <span class="text-dark">{{ $item['nama'] ?? 'Barang' }} <span class="text-muted">x{{ $item['jumlah'] ?? 1 }}</span></span>
                    <span class="fw-medium struk-nominal">Rp {{ number_format((float) ($item['subtotal'] ?? 0), 0, ',', '.') }}</span>
                </div>
            @endforeach
        @elseif ($detailRelasi->isNotEmpty())
            @foreach ($detailRelasi as $item)
                <div class="struk-baris">
                    <span class="text-dark">{{ $item->nama_barang ?? optional($item->barang)->nama ?? 'Barang' }} <span class="text-muted">x{{ $item->jumlah }}</span></span>
                    <span class="fw-medium struk-nominal">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        @else
            <div class="struk-baris">
                <span class="text-dark">{{ optional($transaksi->barang)->nama ?? ('Barang #' . $transaksi->barang_id) }} <span class="text-muted">x{{ $transaksi->jumlah_barang }}</span></span>
                <span class="fw-medium struk-nominal">Rp {{ number_format((float) $transaksi->total, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="garis"></div>

        <div class="struk-baris fw-bold fs-6 text-dark">
            <span>Total</span>
            <span class="text-primary struk-nominal">Rp {{ number_format((float) $transaksi->total, 0, ',', '.') }}</span>
        </div>
        <div class="struk-baris">
            <span class="text-muted">Uang Diterima</span>
            <span class="struk-nominal">Rp {{ number_format((float) $transaksi->uang_diterima, 0, ',', '.') }}</span>
        </div>
        <div class="struk-baris">
            <span class="text-muted">Kembalian</span>
            <span class="fw-semibold struk-nominal">Rp {{ number_format((float) $transaksi->kembalian, 0, ',', '.') }}</span>
        </div>

        <div class="garis"></div>

        <div class="text-center text-muted">Terima kasih atas kunjungan Anda.</div>
    </div>

    @if (request()->boolean('cetak'))
        <script>
            window.addEventListener('load', () => {
                setTimeout(() => {
                    window.print();
                }, 150);
            });
        </script>
    @endif
</body>
</html>