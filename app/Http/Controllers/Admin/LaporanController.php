<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Admin: laporan penjualan harian, bulanan, dan tahunan.
 */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Mode laporan: harian, bulanan, atau tahunan.
        $mode = $request->query('mode');
        if (! in_array($mode, ['harian', 'bulanan', 'tahunan'], true)) {
            $mode = 'harian';
        }

        // 2. Tanggal acuan sesuai pilihan di layar (jika tidak valid, pakai hari ini).
        $acuan = $this->ambilTanggalAcuan($mode, $request);

        // 3. Rentang waktu: dari kapan sampai kapan.
        if ($mode === 'harian') {
            $mulai = $acuan->copy()->startOfDay();
            $selesai = $acuan->copy()->endOfDay();
            $labelPeriode = $acuan->translatedFormat('d F Y');
        } elseif ($mode === 'bulanan') {
            $mulai = $acuan->copy()->startOfMonth();
            $selesai = $acuan->copy()->endOfMonth();
            $labelPeriode = $acuan->translatedFormat('F Y');
        } else {
            $mulai = $acuan->copy()->startOfYear();
            $selesai = $acuan->copy()->endOfYear();
            $labelPeriode = $acuan->format('Y');
        }

        // 4. Ambil semua transaksi pada rentang itu.
        $daftarTransaksi = Transaksi::with('kasir')
            ->whereBetween('created_at', [$mulai, $selesai])
            ->orderBy('created_at')
            ->get();

        // 5. Ringkasan angka di bagian atas.
        $jumlahTransaksi = $daftarTransaksi->count();
        $totalPenjualan = (int) $daftarTransaksi->sum('total');

        $ringkasan = [
            'total' => $totalPenjualan,
            'transaksi' => $jumlahTransaksi,
            'barang' => (int) $daftarTransaksi->sum('jumlah_barang'),
            'rata_rata' => $jumlahTransaksi > 0 ? (int) round($totalPenjualan / $jumlahTransaksi) : 0,
        ];

        // 6. Kelompok untuk grafik: per jam (harian), per tanggal (bulanan), per bulan (tahunan).
        $kelompok = []; // kunci => label
        if ($mode === 'harian') {
            for ($jam = 0; $jam <= 23; $jam++) {
                $kelompok[$jam] = str_pad($jam, 2, '0', STR_PAD_LEFT);
            }
        } elseif ($mode === 'bulanan') {
            for ($tanggal = 1; $tanggal <= $acuan->daysInMonth; $tanggal++) {
                $kelompok[$tanggal] = (string) $tanggal;
            }
        } else {
            for ($bulan = 1; $bulan <= 12; $bulan++) {
                $kelompok[$bulan] = Carbon::create($acuan->year, $bulan, 1)->translatedFormat('M');
            }
        }

        // 7. Hitung total tiap kelompok.
        $baris = [];
        foreach ($kelompok as $kunci => $label) {
            $milikKelompok = $daftarTransaksi->filter(
                fn (Transaksi $t) => $this->kunciKelompok($mode, $t) === $kunci
            );

            $baris[] = [
                'label' => $label,
                'transaksi' => $milikKelompok->count(),
                'barang' => (int) $milikKelompok->sum('jumlah_barang'),
                'total' => (int) $milikKelompok->sum('total'),
            ];
        }

        // 8. Tinggi batang grafik dalam persen (0-100).
        $tertinggi = max(1, ...array_column($baris, 'total'));
        foreach ($baris as $i => $b) {
            $baris[$i]['persen'] = (int) round($b['total'] / $tertinggi * 100);
        }

        return view('admin.laporan', [
            'mode' => $mode,
            'acuan' => $acuan,
            'labelPeriode' => $labelPeriode,
            'ringkasan' => $ringkasan,
            'baris' => $baris,
            // Tabel rinci hanya untuk laporan harian: transaksi terbaru di atas.
            'daftarTransaksi' => $mode === 'harian' ? $daftarTransaksi->sortByDesc('created_at')->values() : collect(),
            'daftarTahun' => range(now()->year, now()->year - 5),
        ]);
    }

    // Membaca tanggal dari alamat halaman, misalnya ?mode=bulanan&bulan=2026-12
    private function ambilTanggalAcuan(string $mode, Request $request): Carbon
    {
        try {
            if ($mode === 'harian') {
                return Carbon::createFromFormat('!Y-m-d', (string) $request->query('tanggal', now()->format('Y-m-d')));
            }
            if ($mode === 'bulanan') {
                return Carbon::createFromFormat('!Y-m', (string) $request->query('bulan', now()->format('Y-m')));
            }

            return Carbon::createFromFormat('!Y', (string) $request->query('tahun', now()->format('Y')));
        } catch (\Throwable) {
            return now();
        }
    }

    // Menentukan sebuah transaksi masuk ke kelompok mana (jam / tanggal / bulan).
    private function kunciKelompok(string $mode, Transaksi $transaksi): int
    {
        return match ($mode) {
            'harian' => (int) $transaksi->created_at->format('G'),   // jam 0-23
            'bulanan' => (int) $transaksi->created_at->format('j'),  // tanggal 1-31
            default => (int) $transaksi->created_at->format('n'),    // bulan 1-12
        };
    }
}