<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $kataCari = trim((string) $request->query('cari', ''));
        $kategori = $request->query('kategori');

        $query = Barang::query();

        if ($kataCari !== '') {
            $query->where(function ($q) use ($kataCari) {
                $q->where('nama', 'like', "%{$kataCari}%")
                    ->orWhere('kode', 'like', "%{$kataCari}%");
            });
        }

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        $daftarBarang = $query->orderBy('nama')->get();

        return view('admin.barang', [
            'daftarBarang' => $daftarBarang,
            'barangMenipis' => Barang::where('stok', '<=', Barang::BATAS_MENIPIS ?? 5)->orderBy('stok')->get(),
            'daftarKategori' => defined(Barang::class . '::KATEGORI') ? Barang::KATEGORI : [],
            'jumlahJenis' => Barang::count(),
            'kataCari' => $kataCari,
            'kategoriDipilih' => $kategori,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['nullable', 'string', 'max:50', 'unique:barang,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $kode = !empty($data['kode'])
            ? strtoupper(trim($data['kode']))
            : $this->buatKodeUnik();

        Barang::create([
            'kode' => $kode,
            'nama' => $data['nama'],
            'kategori' => $data['kategori'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
        ]);

        return redirect()->route('admin.barang.index')
            ->with('sukses', 'Barang berhasil ditambahkan.');
    }

    public function ubah(Request $request, Barang $barang): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['nullable', 'string', 'max:50', 'unique:barang,kode,' . $barang->id],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $barang->update([
            'kode' => !empty($data['kode']) ? strtoupper(trim($data['kode'])) : $barang->kode,
            'nama' => $data['nama'],
            'kategori' => $data['kategori'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
        ]);

        return redirect()->route('admin.barang.index')
            ->with('sukses', 'Barang berhasil diperbarui.');
    }

    public function hapus(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('sukses', 'Barang berhasil dihapus.');
    }

    public function isiUlang(Request $request, Barang $barang): RedirectResponse
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $barang->increment('stok', $data['jumlah']);

        return redirect()->route('admin.barang.index')
            ->with('sukses', 'Stok barang berhasil ditambahkan.');
    }

    private function buatKodeUnik(): string
    {
        do {
            $kode = 'BRG-' . strtoupper(Str::random(6));
        } while (Barang::where('kode', $kode)->exists());

        return $kode;
    }
}