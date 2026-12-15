<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Traits\ActivityLogTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class KatalogController extends Controller
{
    use ActivityLogTrait;

    /**
     * Menampilkan katalog produk yang tersedia.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ], [
            'search.string' => 'Pencarian harus berupa teks.',
            'search.max' => 'Pencarian maksimal 100 karakter.',
        ]);

        $search = trim($validated['search'] ?? '');

        $query = Produk::where('status_produk', 'Tersedia');

        if ($search !== '') {
            $query->where('nama_produk', 'LIKE', '%' . $search . '%');
        }

        $data = $query->get();

        return view('pembeli.katalog', compact('data'));
    }

    /**
     * Menampilkan detail produk.
     */
    public function detail($id)
    {
        $id = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            abort(404, 'Produk tidak ditemukan.');
        }

        $produk = Produk::where('id_produk', $id)
            ->where('status_produk', 'Tersedia')
            ->firstOrFail();

        return view('pembeli.detail_produk', compact('produk'));
    }

    /**
     * Menampilkan halaman checkout.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'id_produk' => [
                'required',
                'integer',
                'min:1',
                'exists:tb_produk,id_produk'
            ],

            'jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:1000'
            ],
        ], [
            'id_produk.required' => 'Produk wajib dipilih.',
            'id_produk.integer' => 'ID produk tidak valid.',
            'id_produk.min' => 'ID produk tidak valid.',
            'id_produk.exists' => 'Produk tidak ditemukan.',

            'jumlah.required' => 'Jumlah pembelian wajib diisi.',
            'jumlah.integer' => 'Jumlah pembelian harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah pembelian minimal 1.',
            'jumlah.max' => 'Jumlah pembelian maksimal 1000 item.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI AKUN PEMBELI
        |--------------------------------------------------------------------------
        */

        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/pembeli/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $akun = DB::table('tb_user')
            ->where('id_user', $userId)
            ->where('role', 'pembeli')
            ->first();

        if (!$akun) {
            Session::invalidate();
            Session::regenerateToken();

            return redirect('/pembeli/login')
                ->with('error', 'Sesi akun tidak valid. Silakan login kembali.');
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI PRODUK DAN STOK
        |--------------------------------------------------------------------------
        */

        $produk = Produk::where('id_produk', $validated['id_produk'])
            ->where('status_produk', 'Tersedia')
            ->firstOrFail();

        $jumlah = (int) $validated['jumlah'];

        if ((int) $produk->stok < $jumlah) {
            return redirect()->back()
                ->withErrors([
                    'jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | PERHITUNGAN HARGA DARI DATABASE
        |--------------------------------------------------------------------------
        */

        $subtotal = $produk->harga * $jumlah;
        $ongkir = 10000;
        $total = $subtotal + $ongkir;

        $namaPembeli = $akun->nama ?? '';
        $noHp = $akun->no_hp ?? '';

        return view('pembeli.checkout', compact(
            'produk',
            'jumlah',
            'subtotal',
            'ongkir',
            'total',
            'namaPembeli',
            'noHp'
        ));
    }

    /**
     * Memproses pesanan Pembeli yang sedang login.
     */
    public function prosesPesanan(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | NORMALISASI INPUT
        |--------------------------------------------------------------------------
        */

        $request->merge([
            'nama' => is_string($request->input('nama'))
                ? trim($request->input('nama'))
                : $request->input('nama'),

            'no_hp' => is_string($request->input('no_hp'))
                ? trim($request->input('no_hp'))
                : $request->input('no_hp'),

            'alamat' => is_string($request->input('alamat'))
                ? trim($request->input('alamat'))
                : $request->input('alamat'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT PESANAN
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'id_produk' => [
                'required',
                'integer',
                'min:1',
                'exists:tb_produk,id_produk'
            ],

            'nama' => [
                'required',
                'string',
                'max:50',
                'regex:/^[\pL\pM\s\'.-]+$/u'
            ],

            'no_hp' => [
                'required',
                'string',
                'regex:/^[0-9]{10,15}$/'
            ],

            'alamat' => [
                'required',
                'string',
                'min:5',
                'max:255'
            ],

            'jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:1000'
            ],

            'metode' => [
                'required',
                'string',
                'in:COD,Transfer'
            ],

        ], [
            'id_produk.required' => 'Produk wajib dipilih.',
            'id_produk.integer' => 'ID produk tidak valid.',
            'id_produk.min' => 'ID produk tidak valid.',
            'id_produk.exists' => 'Produk tidak ditemukan.',

            'nama.required' => 'Nama pembeli wajib diisi.',
            'nama.string' => 'Nama pembeli harus berupa teks.',
            'nama.max' => 'Nama pembeli maksimal 50 karakter.',
            'nama.regex' => 'Nama pembeli hanya boleh berisi huruf, spasi, tanda titik, apostrof, dan tanda hubung.',

            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus terdiri dari 10 sampai 15 angka.',

            'alamat.required' => 'Alamat pengiriman wajib diisi.',
            'alamat.min' => 'Alamat pengiriman minimal 5 karakter.',
            'alamat.max' => 'Alamat pengiriman maksimal 255 karakter.',

            'jumlah.required' => 'Jumlah pembelian wajib diisi.',
            'jumlah.integer' => 'Jumlah pembelian harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah pembelian minimal 1.',
            'jumlah.max' => 'Jumlah pembelian maksimal 1000 item.',

            'metode.required' => 'Metode pembayaran wajib dipilih.',
            'metode.string' => 'Metode pembayaran tidak valid.',
            'metode.in' => 'Metode pembayaran harus COD atau Transfer.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI SESSION
        |--------------------------------------------------------------------------
        */

        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/pembeli/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPesanan = null;

        try {
            DB::transaction(function () use (
                $validated,
                $userId,
                &$idPesanan
            ) {
                /*
                |--------------------------------------------------------------------------
                | 1. VERIFIKASI AKUN PEMBELI
                |--------------------------------------------------------------------------
                */

                $user = DB::table('tb_user')
                    ->where('id_user', $userId)
                    ->where('role', 'pembeli')
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    abort(403, 'Akun Pembeli tidak valid.');
                }

                /*
                |--------------------------------------------------------------------------
                | 2. KUNCI DAN VERIFIKASI PRODUK
                |--------------------------------------------------------------------------
                */

                $produk = Produk::where('id_produk', $validated['id_produk'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $validated['jumlah'];

                if ($produk->status_produk !== 'Tersedia') {
                    throw ValidationException::withMessages([
                        'error' => 'Produk tidak tersedia untuk pembelian.'
                    ]);
                }

                $stokAwal = (int) $produk->stok;

                if ($stokAwal < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Stok tidak mencukupi. Tersedia: '
                            . $stokAwal . ', diminta: ' . $jumlah
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | 3. PERBARUI ATAU BUAT PROFIL PEMBELI
                |--------------------------------------------------------------------------
                */

                $pembeli = DB::table('tb_pembeli')
                    ->where('id_user', $userId)
                    ->lockForUpdate()
                    ->first();

                $dataPembeli = [
                    'nama_pembeli' => $validated['nama'],
                    'no_hp' => $validated['no_hp'],
                    'alamat' => $validated['alamat'],
                ];

                if ($pembeli) {
                    DB::table('tb_pembeli')
                        ->where('id_pembeli', $pembeli->id_pembeli)
                        ->update($dataPembeli);

                    $idPembeli = $pembeli->id_pembeli;
                } else {
                    $idPembeli = DB::table('tb_pembeli')
                        ->insertGetId(array_merge(
                            $dataPembeli,
                            ['id_user' => $userId]
                        ));
                }

                /*
                |--------------------------------------------------------------------------
                | 4. HITUNG TOTAL HARGA DARI DATABASE
                |--------------------------------------------------------------------------
                */

                $ongkir = 10000;
                $subtotal = $produk->harga * $jumlah;
                $totalBayar = $subtotal + $ongkir;

                /*
                |--------------------------------------------------------------------------
                | 5. SIMPAN PESANAN
                |--------------------------------------------------------------------------
                */

                $idPesanan = DB::table('tb_pesanan')->insertGetId([
                    'id_pembeli' => $idPembeli,
                    'tgl_pesanan' => now(),
                    'total_harga' => $totalBayar,
                    'jumlah_pesanan' => $jumlah,
                    'status_pesanan' => 'Menunggu',
                ]);

                /*
                |--------------------------------------------------------------------------
                | 6. SIMPAN DETAIL PESANAN
                |--------------------------------------------------------------------------
                */

                DB::table('tb_detail_pesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $produk->harga,
                ]);

                /*
                |--------------------------------------------------------------------------
                | 7. SIMPAN PEMBAYARAN
                |--------------------------------------------------------------------------
                */

                DB::table('tb_pembayaran')->insert([
                    'id_pesanan' => $idPesanan,
                    'metode_bayar' => $validated['metode'],
                    'status_pembayaran' => (
                        $validated['metode'] === 'COD'
                            ? 'Belum Bayar'
                            : 'Menunggu Pembayaran'
                    ),
                    'tgl_bayar' => now(),
                ]);

                /*
                |--------------------------------------------------------------------------
                | 8. KURANGI STOK
                |--------------------------------------------------------------------------
                */

                $produk->decrement('stok', $jumlah);

                $stokAkhir = $stokAwal - $jumlah;

                /*
                |--------------------------------------------------------------------------
                | 9. CATAT AKTIVITAS
                |--------------------------------------------------------------------------
                */

                $this->logProcess(
                    'tb_pesanan',
                    $idPesanan,
                    'ORDER_CREATED',
                    [
                        'id_user' => $userId,
                        'id_pembeli' => $idPembeli,
                        'id_produk' => $produk->id_produk,
                        'jumlah' => $jumlah,
                        'total_harga' => $totalBayar,
                        'metode_bayar' => $validated['metode'],
                        'stok_awal' => $stokAwal,
                        'stok_akhir' => $stokAkhir,
                    ]
                );
            });

            return redirect('/riwayat/' . $idPesanan)
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (Throwable $e) {

            // Biarkan validasi dan HTTP error ditangani Laravel.
            if (
                $e instanceof ValidationException ||
                $e instanceof HttpExceptionInterface
            ) {
                throw $e;
            }

            report($e);

            // Catat kegagalan tanpa menampilkan detail teknis kepada pembeli.
            try {
                $this->logActivity(
                    'PROCESS_FAILED',
                    'tb_pesanan',
                    null,
                    [
                        'user_id' => $userId,
                        'reason' => $e->getMessage(),
                    ]
                );
            } catch (Throwable $logError) {
                report($logError);
            }

            return redirect()->back()
                ->withErrors([
                    'error' => 'Gagal membuat pesanan. Silakan coba kembali.'
                ])
                ->withInput($request->except([
                    'password',
                    'password_confirmation'
                ]));
        }
    }

    /**
     * Menampilkan detail riwayat satu pesanan milik Pembeli login.
     */
    public function riwayat($id)
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/pembeli/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $pesanan = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pembeli',
                'p.id_pembeli',
                '=',
                'pembeli.id_pembeli'
            )
            ->join(
                'tb_detail_pesanan as d',
                'p.id_pesanan',
                '=',
                'd.id_pesanan'
            )
            ->join(
                'tb_produk as pr',
                'd.id_produk',
                '=',
                'pr.id_produk'
            )
            ->join(
                'tb_pembayaran as pay',
                'p.id_pesanan',
                '=',
                'pay.id_pesanan'
            )
            ->where('p.id_pesanan', $id)
            ->where('pembeli.id_user', $userId)
            ->select(
                'p.*',
                'd.jumlah',
                'pr.nama_produk',
                'pr.gambar',
                'pay.metode_bayar',
                'pay.status_pembayaran'
            )
            ->first();

        // Jangan tampilkan pesanan milik akun lain.
        abort_if(!$pesanan, 404);

        return view('pembeli.riwayat', compact('pesanan'));
    }

    /**
     * Menampilkan seluruh pesanan milik Pembeli yang sedang login.
     */
    public function lihatPesanan()
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/pembeli/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pesanan = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pembeli',
                'p.id_pembeli',
                '=',
                'pembeli.id_pembeli'
            )
            ->join(
                'tb_detail_pesanan as d',
                'p.id_pesanan',
                '=',
                'd.id_pesanan'
            )
            ->join(
                'tb_produk as pr',
                'd.id_produk',
                '=',
                'pr.id_produk'
            )
            ->where('pembeli.id_user', $userId)
            ->select(
                'p.*',
                'd.jumlah',
                'pr.nama_produk',
                'pr.gambar'
            )
            ->orderBy('p.id_pesanan', 'DESC')
            ->get();

        return view('pembeli.lihat_pesanan', compact('pesanan'));
    }
}
