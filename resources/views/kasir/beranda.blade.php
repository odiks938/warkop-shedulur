@extends('tata_letak.aplikasi')
@section('judul', 'Kasir - KasirKu POS')

@section('isi')
<div x-data="kasir({{ Js::from($daftarBarang) }}, @js(route('kasir.bayar')))"
     x-cloak
     class="position-relative">

    <style>
        .kasir-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            overflow-y: auto;
        }
        .kasir-overlay[style*="display: none"] {
            display: none !important;
        }
        .kasir-item-card {
            transition: transform 0.12s ease, box-shadow 0.12s ease;
            min-width: 0;
        }
        .kasir-item-card:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.08);
        }
    </style>

    {{-- Peringatan stok menipis --}}
    <template x-if="barangMenipis.length">
        <div role="alert" class="alert alert-warning border-0 shadow-sm mb-4">
            <span class="fw-bold">Stok menipis / habis:</span>
            <span x-text="barangMenipis.map(b => b.nama + ' (' + b.stok + ')').join(', ')"></span>
        </div>
    </template>

    <div class="row g-4 align-items-start">

        {{-- Kiri: daftar barang --}}
        <section class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3 d-flex flex-wrap align-items-center gap-2">
                    <label for="cari" class="visually-hidden">Cari barang</label>
                    <input id="cari"
                           type="text"
                           x-model="kataCari"
                           placeholder="Cari barang..."
                           class="form-control flex-grow-1"
                           style="min-width: 200px; max-width: 100%;">

                    <div class="d-flex flex-wrap gap-1">
                        <template x-for="k in daftarKategori" :key="k">
                            <button type="button"
                                    @click="kategori = k"
                                    :class="kategori === k ? 'btn-primary' : 'btn-outline-primary'"
                                    class="btn btn-sm fw-semibold"
                                    x-text="k"></button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
                <template x-for="b in barangTersaring" :key="b.id">
                    <div class="col" style="min-width: 0;">
                        <button type="button"
                                @click="tambah(b)"
                                :disabled="sisa(b) <= 0"
                                :class="sisa(b) <= 0 ? 'opacity-50' : ''"
                                class="card kasir-item-card h-100 w-100 text-start border-0 shadow-sm p-3 position-relative bg-white">
                            <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary fw-bold fs-4 mb-2"
                                 style="height: 68px;"
                                 x-text="b.nama.charAt(0)"></div>
                            <div class="fw-semibold text-dark text-break" x-text="b.nama"></div>
                            <div class="small fw-semibold text-primary mt-1" x-text="rupiah(b.harga)"></div>
                            <div class="small fw-semibold mt-auto pt-2"
                                 :class="sisa(b) <= 0 ? 'text-danger' : (sisa(b) <= 5 ? 'text-warning-emphasis' : 'text-muted')"
                                 x-text="sisa(b) <= 0 ? 'Stok habis' : (sisa(b) <= 5 ? 'Stok menipis: ' + sisa(b) : 'Stok: ' + sisa(b))"></div>
                            <span x-show="keranjang[b.id]"
                                  x-text="keranjang[b.id]"
                                  class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-primary"></span>
                        </button>
                    </div>
                </template>
            </div>
        </section>

        {{-- Kanan: pesanan --}}
        <aside class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                    <h2 class="h5 fw-bold mb-0">Pesanan</h2>
                    <button type="button"
                            @click="keranjang = {}"
                            class="btn btn-sm btn-link text-danger p-0 text-decoration-none fw-semibold">Kosongkan</button>
                </div>

                <div class="card-body d-flex flex-column gap-3 p-4">
                    <p x-show="!baris.length" class="py-4 text-center text-muted mb-0">
                        Belum ada barang. Pilih barang di sebelah kiri.
                    </p>

                    <template x-for="r in baris" :key="r.id">
                        <div class="d-flex align-items-center gap-2 border-bottom pb-3">
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="fw-semibold text-truncate" x-text="r.nama"></div>
                                <div class="small text-muted" x-text="rupiah(r.harga)"></div>
                            </div>
                            <button type="button"
                                    aria-label="Kurangi"
                                    @click="ubahJumlah(r, -1)"
                                    class="btn btn-outline-secondary btn-sm px-2">&minus;</button>
                            <span class="text-center fw-semibold" style="width: 24px;" x-text="r.jumlah"></span>
                            <button type="button"
                                    aria-label="Tambah"
                                    @click="ubahJumlah(r, 1)"
                                    class="btn btn-outline-secondary btn-sm px-2">+</button>
                            <div class="text-end fw-semibold" style="width: 96px;" x-text="rupiah(r.subtotal)"></div>
                        </div>
                    </template>

                    <div class="d-flex align-items-center justify-content-between fs-5 fw-bold pt-1">
                        <span>Total</span>
                        <span class="text-primary" x-text="rupiah(total)"></span>
                    </div>

                    <button type="button"
                            @click="bukaCheckout()"
                            :disabled="!baris.length"
                            class="btn btn-primary btn-lg w-100 fw-semibold">Bayar</button>
                </div>
            </div>
        </aside>
    </div>

    {{-- Jendela 1: Checkout --}}
    <div x-show="jendela === 'checkout'"
         x-cloak
         class="kasir-overlay"
         style="z-index: 1050; display: none;">
        <div class="card w-100 shadow-lg border-0 rounded-4" style="max-width: 520px;">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h2 class="h5 fw-bold mb-0">Checkout</h2>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
                <div class="border-bottom pb-3 d-flex flex-column gap-2">
                    <template x-for="r in baris" :key="r.id">
                        <div class="d-flex justify-content-between gap-3">
                            <span x-text="r.nama + ' x' + r.jumlah"></span>
                            <span class="fw-semibold" x-text="rupiah(r.subtotal)"></span>
                        </div>
                    </template>
                </div>

                <div class="d-flex align-items-center justify-content-between fs-4 fw-bold">
                    <span>Total</span>
                    <span class="text-primary" x-text="rupiah(total)"></span>
                </div>

                <div class="d-flex gap-2 pt-1">
                    <button type="button"
                            @click="jendela = null"
                            class="btn btn-outline-secondary flex-fill fw-semibold py-2">Kembali</button>
                    <button type="button"
                            @click="jendela = 'bayar'"
                            class="btn btn-primary flex-grow-1 fw-semibold py-2">Lanjut ke pembayaran</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Jendela 2: Pembayaran tunai --}}
    <div x-show="jendela === 'bayar'"
         x-cloak
         class="kasir-overlay"
         style="z-index: 1050; display: none;">
        <div class="card w-100 shadow-lg border-0 rounded-4" style="max-width: 448px;">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h2 class="h5 fw-bold mb-0">Pembayaran tunai</h2>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
                <div class="fs-2 fw-bold text-primary" x-text="rupiah(total)"></div>

                <div class="d-flex flex-column gap-2">
                    <label for="uang" class="form-label fw-semibold mb-0">Uang diterima (Rp)</label>
                    <input id="uang"
                           type="text"
                           inputmode="numeric"
                           placeholder="0"
                           :value="uang ? Number(uang).toLocaleString('id-ID') : ''"
                           @input="uang = $event.target.value.replace(/\D/g, '')"
                           class="form-control form-control-lg fw-semibold">

                    <div class="d-flex gap-2 mt-1">
                        <button type="button"
                                @click="uang = String(total)"
                                class="btn btn-outline-primary btn-sm flex-fill fw-semibold">Uang pas</button>
                        <button type="button"
                                @click="uang = '50000'"
                                class="btn btn-outline-primary btn-sm flex-fill fw-semibold">50.000</button>
                        <button type="button"
                                @click="uang = '100000'"
                                class="btn btn-outline-primary btn-sm flex-fill fw-semibold">100.000</button>
                    </div>

                    <div class="d-flex justify-content-between fs-5 fw-bold pt-2">
                        <span x-text="uangAngka >= total ? 'Kembalian' : 'Kurang'"></span>
                        <span x-text="rupiah(Math.abs(uangAngka - total))"></span>
                    </div>
                </div>

                <p x-show="pesanGalat"
                   x-text="pesanGalat"
                   role="alert"
                   class="small fw-semibold text-danger mb-0"></p>

                <div class="d-flex gap-2 pt-1">
                    <button type="button"
                            @click="jendela = 'checkout'"
                            :disabled="memproses"
                            class="btn btn-outline-secondary flex-fill fw-semibold py-2">Batal</button>
                    <button type="button"
                            @click="bayar()"
                            :disabled="memproses || uangAngka < total"
                            class="btn btn-primary flex-grow-1 fw-semibold py-2"
                            x-text="memproses ? 'Memproses...' : 'Konfirmasi pembayaran'"></button>
                </div>
            </div>
        </div>
    </div>

    {{-- Jendela 3: Struk (otomatis tercetak) --}}
    <div x-show="jendela === 'selesai'"
         x-cloak
         class="kasir-overlay"
         style="z-index: 1060; display: none;">
        <div class="card w-100 shadow-lg border-0 rounded-4" style="max-width: 384px;">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h2 class="h6 fw-bold text-primary mb-0">Pembayaran berhasil</h2>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
                <template x-if="urlStruk">
                    <iframe x-ref="struk"
                            :src="urlStruk"
                            title="Struk"
                            class="w-100 rounded border"
                            style="height: 420px;"></iframe>
                </template>
                <div class="d-flex gap-2">
                    <button type="button"
                            @click="$refs.struk && $refs.struk.contentWindow.print()"
                            class="btn btn-outline-primary flex-fill fw-semibold py-2">Cetak ulang</button>
                    <button type="button"
                            @click="transaksiBaru()"
                            class="btn btn-primary flex-fill fw-semibold py-2">Transaksi baru</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function kasir(dataBarang, urlBayar) {
    return {
        barang: dataBarang,
        urlBayar: urlBayar,
        keranjang: {},
        kataCari: '',
        kategori: 'Semua',
        jendela: null,
        uang: '',
        pesanGalat: '',
        memproses: false,
        urlStruk: '',

        rupiah(angka) { return 'Rp ' + Number(angka).toLocaleString('id-ID'); },

        get daftarKategori() {
            const kategoriUnik = this.barang
                .map(b => b.kategori)
                .filter(k => typeof k === 'string' && k.trim() !== '');

            return ['Semua', ...new Set(kategoriUnik)];
        },

        get barangTersaring() {
            const kata = this.kataCari.trim().toLowerCase();
            return this.barang.filter(b =>
                (this.kategori === 'Semua' || b.kategori === this.kategori) &&
                (!kata || b.nama.toLowerCase().includes(kata))
            );
        },

        get barangMenipis() { return this.barang.filter(b => b.stok <= 5); },

        get baris() {
            return this.barang
                .filter(b => this.keranjang[b.id])
                .map(b => ({ ...b, jumlah: this.keranjang[b.id], subtotal: b.harga * this.keranjang[b.id] }));
        },

        get total() { return this.baris.reduce((jumlah, r) => jumlah + r.subtotal, 0); },
        get uangAngka() { return Number(String(this.uang).replace(/\D/g, '')) || 0; },

        sisa(b) { return b.stok - (this.keranjang[b.id] || 0); },

        tambah(b) {
            if (this.sisa(b) > 0) this.keranjang[b.id] = (this.keranjang[b.id] || 0) + 1;
        },

        ubahJumlah(r, selisih) {
            const baru = (this.keranjang[r.id] || 0) + selisih;
            if (baru > r.stok) return;
            if (baru <= 0) delete this.keranjang[r.id];
            else this.keranjang[r.id] = baru;
        },

        bukaCheckout() {
            if (this.baris.length) { this.pesanGalat = ''; this.jendela = 'checkout'; }
        },

        async bayar() {
            this.memproses = true;
            this.pesanGalat = '';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                if (!this.urlBayar) {
                    this.pesanGalat = 'URL pembayaran belum tersedia.';
                    return;
                }

                const jawaban = await fetch(this.urlBayar, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        barang: this.baris.map(r => ({ id: r.id, jumlah: r.jumlah })),
                        uang_diterima: this.uangAngka,
                    }),
                });

                const teksMentah = await jawaban.text();
                let data = null;

                try {
                    data = teksMentah ? JSON.parse(teksMentah) : null;
                } catch (_) {
                    data = null;
                }

                if (!jawaban.ok) {
                    if (data?.errors) {
                        this.pesanGalat = Object.values(data.errors).flat().join(' ');
                    } else if (data?.message) {
                        this.pesanGalat = data.message;
                    } else {
                        this.pesanGalat = `Gagal memproses pembayaran (HTTP ${jawaban.status}).`;
                    }
                    return;
                }

                if (!data?.berhasil || !data?.url_struk) {
                    this.pesanGalat = 'Respons pembayaran dari server tidak lengkap.';
                    return;
                }

                if (data.stok) {
                    this.barang.forEach(b => {
                        const stokBaru = data.stok[b.id] ?? data.stok[String(b.id)];
                        if (stokBaru !== undefined) b.stok = stokBaru;
                    });
                }

                this.keranjang = {};
                this.urlStruk = data.url_struk;
                this.jendela = 'selesai';
            } catch (e) {
                console.error('Error saat bayar:', e);
                this.pesanGalat = 'Koneksi bermasalah. Coba lagi.';
            } finally {
                this.memproses = false;
            }
        },

        transaksiBaru() {
            this.jendela = null;
            this.urlStruk = '';
            this.uang = '';
        },
    };
}
</script>
@endsection