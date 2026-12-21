<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Admin: mengelola akun kasir.
 */
class AkunKasirController extends Controller
{
    public function index(): View
    {
        $daftarKasir = Pengguna::query()
            ->where('peran', 'kasir')
            ->orderBy('nama')
            ->get();

        return view('admin.akun_kasir', [
            'daftarKasir' => $daftarKasir,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'kata_sandi' => ['required', 'string', 'min:8'],
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'peran' => 'kasir',
            'status' => true,
        ]);

        return back()->with('sukses', "Akun kasir {$pengguna->nama} berhasil dibuat.");
    }

    public function ubahStatus(Pengguna $pengguna): RedirectResponse
    {
        $this->pastikanKasir($pengguna);

        $statusBaru = ! $pengguna->status;
        $pengguna->update(['status' => $statusBaru]);

        $keterangan = $statusBaru ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('sukses', "Akun {$pengguna->nama} {$keterangan}.");
    }

    public function resetSandi(Pengguna $pengguna): RedirectResponse
    {
        $this->pastikanKasir($pengguna);

        $sandiSementara = Str::password(12, symbols: false);
        $pengguna->update([
            'kata_sandi' => Hash::make($sandiSementara),
        ]);

        return back()->with(
            'sandi_sementara',
            "Kata sandi sementara untuk {$pengguna->nama}: {$sandiSementara}"
        );
    }

    public function hapus(Pengguna $pengguna): RedirectResponse
    {
        $this->pastikanKasir($pengguna);

        $nama = $pengguna->nama;
        $pengguna->delete();

        return back()->with('sukses', "Akun {$nama} dihapus.");
    }

    // Halaman ini hanya boleh mengurus akun berperan kasir (bukan admin).
    private function pastikanKasir(Pengguna $pengguna): void
    {
        abort_unless($pengguna->peran === 'kasir', 404);
    }
}