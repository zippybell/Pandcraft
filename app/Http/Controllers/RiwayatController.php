<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI AKSES PEMILIK
    |--------------------------------------------------------------------------
    */

    private function authorizeOwner()
    {
        if (
            !session()->has('user_id') ||
            !session()->has('user') ||
            session('role') !== 'pemilik'
        ) {
            abort(403, 'Anda tidak memiliki akses untuk halaman ini.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN RIWAYAT PENJUALAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->authorizeOwner();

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
            ->where('p.status_pesanan', 'Selesai')
            ->orderBy('p.id_pesanan', 'DESC')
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
            ->get();

        return view('owner.riwayat_penjualan', compact('data'));
    }
}
