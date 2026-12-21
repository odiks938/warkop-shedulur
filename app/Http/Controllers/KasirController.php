<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Layar kasir: menampilkan barang, memproses pembayaran tunai, dan menampilkan struk.
 */
class KasirController extends Controller
{
    // Halaman kasir.
    public function beranda(): View
    {
        $daftarBarang = Barang::orderBy('nama')
            ->get(['id', 'kode', 'nama', 'kategori', 'harga', 'stok']);

        return view('kasir.beranda', [
            'daftarBarang' => $daftarBarang,
        ]);
    }

    // Dipanggil oleh JavaScript saat kasir menekan "Konfirmasi pembayaran".
    public function bayar(Request $request): JsonResponse
    {
        $data = $request->validate([
            'barang' => ['required', 'array', 'min:1'],
            'barang.*.id' => ['required', 'integer', 'exists:barang,id'],
            'barang.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'uang_diterima' => ['required', 'integer', 'min:0'],
        ]);

        $rincianItem = [];

        $transaksi = DB::transaction(function () use ($data, &$rincianItem) {

            // Langkah 1: gabungkan jumlah bila barang yang sama muncul dua kali.
            $jumlahPerBarang = [];
            foreach ($data['barang'] as $baris) {
                $id = (int) $baris['id'];
                $jumlahPerBarang[$id] = ($jumlahPerBarang[$id] ?? 0) + (int) $baris['jumlah'];
            }

            // Langkah 2: ambil barang dari database dan kunci barisnya.
            $daftarBarang = Barang::whereIn('id', array_keys($jumlahPerBarang))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Langkah 3: cek stok dan hitung total. Harga SELALU diambil dari database.
            $total = 0;
            $jumlahBarang = 0;

            foreach ($jumlahPerBarang as $id => $jumlah) {
                $barang = $daftarBarang->get($id);

                if (! $barang) {
                    throw ValidationException::withMessages([
                        'barang' => 'Salah satu barang tidak ditemukan.',
                    ]);
                }

                if ($barang->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'barang' => "Stok {$barang->nama} tidak cukup (sisa {$barang->stok}).",
                    ]);
                }

                $subtotal = (int) $barang->harga * $jumlah;
                $total += $subtotal;
                $jumlahBarang += $jumlah;

                $rincianItem[] = [
                    'id' => $barang->id,
                    'nama' => $barang->nama,
                    'harga' => (int) $barang->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            // Langkah 4: pastikan uang cukup.
            if ((int) $data['uang_diterima'] < $total) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang yang diterima kurang dari total belanja.',
                ]);
            }

            // Langkah 5: simpan transaksi sesuai kolom yang ada pada tabel transaksi.
            $transaksi = Transaksi::create([
                'barang_id' => (int) array_key_first($jumlahPerBarang),
                'jumlah_barang' => $jumlahBarang,
                'total' => $total,
                'uang_diterima' => (int) $data['uang_diterima'],
                'kembalian' => (int) $data['uang_diterima'] - $total,
            ]);

            // Langkah 6: simpan rincian barang (jika tabel detail_transaksi tersedia) dan kurangi stok.
            $adaDetailTransaksi = Schema::hasTable('detail_transaksi');

            foreach ($jumlahPerBarang as $id => $jumlah) {
                $barang = $daftarBarang->get($id);

                if ($adaDetailTransaksi) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $barang->id,
                        'nama_barang' => $barang->nama,
                        'harga' => $barang->harga,
                        'jumlah' => $jumlah,
                        'subtotal' => (int) $barang->harga * $jumlah,
                    ]);
                }

                $barang->decrement('stok', $jumlah);
            }

            return $transaksi;
        });

        // Simpan rincian item dan ID pengguna di cache berdasarkan ID transaksi.
        Cache::put('transaksi_rincian_' . $transaksi->id, $rincianItem, now()->addDays(90));

        $penggunaId = $request->user()?->id ?? auth()->id();
        if ($penggunaId) {
            Cache::put('transaksi_kasir_id_' . $transaksi->id, (int) $penggunaId, now()->addDays(90));
        }

        $idBarangTerlibat = array_keys(
            collect($data['barang'])->mapWithKeys(fn ($item) => [(int) $item['id'] => true])->all()
        );

        $encodedItem = base64_encode(json_encode($rincianItem));
        $urlStruk = route('kasir.struk', [
            'transaksi' => $transaksi,
            'cetak' => 1,
            'item' => $encodedItem,
        ]);

        return response()->json([
            'berhasil' => true,
            'url_struk' => $urlStruk,
            'stok' => Barang::whereIn('id', $idBarangTerlibat)->pluck('stok', 'id'),
        ]);
    }

    // Halaman struk (bisa dicetak).
    public function struk(Request $request, Transaksi $transaksi): View
    {
        $itemDariUrl = [];

        if ($request->filled('item')) {
            $decoded = json_decode(base64_decode((string) $request->query('item'), true) ?: '', true);
            if (is_array($decoded)) {
                $itemDariUrl = $decoded;
            }
        }

        if (empty($itemDariUrl)) {
            $dariCache = Cache::get('transaksi_rincian_' . $transaksi->id);
            if (is_array($dariCache) && ! empty($dariCache)) {
                $itemDariUrl = $dariCache;
            }
        }

        return view('kasir.struk', [
            'transaksi' => $transaksi,
            'itemDariUrl' => $itemDariUrl,
        ]);
    }
}