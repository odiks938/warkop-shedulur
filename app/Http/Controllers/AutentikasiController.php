<?php
namespace App\Http\Controllers;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AutentikasiController extends Controller
{
    public function tampilkanMasuk(): View
    {
        return view('auth.masuk');
    }

    public function formMasuk(): View
    {
        return $this->tampilkanMasuk();
    }

    public function masuk(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'kata_sandi' => ['required', 'string'],
        ]);

        $pengguna = Pengguna::where('email', $kredensial['email'])->first();

        if (! $pengguna) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak valid.',
            ])->onlyInput('email');
        }

        if (! $pengguna->status) {
            return back()
                ->with('menunggu_konfirmasi', 'Akun Anda masih menunggu konfirmasi admin. Silakan hubungi admin untuk mengaktifkan akun.')
                ->onlyInput('email');
        }

        $ingat = $request->boolean('ingat');

        if (Auth::attempt(['email' => $kredensial['email'], 'password' => $kredensial['kata_sandi']], $ingat)) {
            $request->session()->regenerate();

            // Redirect sesuai peran: admin ke laporan, kasir ke beranda kasir
            return $pengguna->adalahAdmin()
                ? redirect()->intended(route('admin.laporan'))
                : redirect()->intended(route('kasir.beranda'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak valid.',
        ])->onlyInput('email');
    }

    public function tampilkanDaftar(): View
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'kata_sandi' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'peran' => 'kasir',
            'status' => false, // Menunggu konfirmasi admin sebelum akun aktif
        ]);

        return redirect()
            ->route('masuk')
            ->with('menunggu_konfirmasi', 'Pendaftaran berhasil! Akun Anda sedang menunggu konfirmasi admin sebelum dapat digunakan.');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk');
    }
}