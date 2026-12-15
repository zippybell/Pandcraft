<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    /**
     * Memastikan pengguna memiliki sesi login yang valid.
     */
    private function checkLogin(): void
    {
        abort_unless(
            session()->has('user_id') &&
            session('user') &&
            session('role'),
            403,
            'Silakan login terlebih dahulu.'
        );
    }

    /**
     * Memvalidasi ID pesanan.
     */
    private function validatePesananId($id): int
    {
        if (
            !is_string($id) && !is_int($id)
        ) {
            abort(404, 'Data pesanan tidak ditemukan.');
        }

        $id = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            abort(404, 'Data pesanan tidak ditemukan.');
        }

        return $id;
    }

    /**
     * Menampilkan daftar pesanan untuk Pemilik.
     */
    public function index()
    {
        $this->checkLogin();

        abort_unless(
            session('role') === 'pemilik',
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );

        $pesan_masuk = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pb',
                'p.id_pembeli',
                '=',
                'pb.id_pembeli'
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
            ->where('p.status_pesanan', 'Menunggu')
            ->orderByDesc('p.id_pesanan')
            ->get();

        $semua = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pb',
                'p.id_pembeli',
                '=',
                'pb.id_pembeli'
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
            ->orderByDesc('p.id_pesanan')
            ->get();

        return view(
            'owner.kelola_pesanan',
            compact('pesan_masuk', 'semua')
        );
    }

    /**
     * Menampilkan detail pesanan untuk Admin dan Pemilik.
     */
    public function detail($id)
    {
        $this->checkLogin();

        abort_unless(
            in_array(session('role'), ['admin', 'pemilik'], true),
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );

        $id = $this->validatePesananId($id);

        $data = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pb',
                'p.id_pembeli',
                '=',
                'pb.id_pembeli'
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
            ->leftJoin(
                'tb_pembayaran as pay',
                'p.id_pesanan',
                '=',
                'pay.id_pesanan'
            )
            ->where('p.id_pesanan', $id)
            ->select(
                'p.*',
                'pb.nama_pembeli',
                'pb.no_hp',
                'pb.alamat',
                'd.jumlah',
                'd.harga_satuan',
                'pr.nama_produk',
                'pr.gambar',
                'pay.metode_bayar',
                'pay.status_pembayaran',
                'pay.tgl_bayar'
            )
            ->first();

        if (!$data) {
            abort(404, 'Data pesanan tidak ditemukan.');
        }

        return view('owner.detail_pesanan', compact('data'));
    }
}
