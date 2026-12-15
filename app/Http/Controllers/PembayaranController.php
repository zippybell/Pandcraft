<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    /**
     * Memastikan hanya Pemilik yang dapat mengakses halaman pembayaran.
     */
    private function authorizeOwner(): void
    {
        abort_unless(
            session()->has('user_id') &&
            session('user') &&
            session('role') === 'pemilik',
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Menampilkan daftar pembayaran untuk Pemilik.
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
            ->select(
                'p.id_pesanan',
                'pb.nama_pembeli',
                'pr.nama_produk',
                'pay.metode_bayar',
                'pay.status_pembayaran',
                'p.total_harga'
            )
            ->orderByDesc('p.id_pesanan')
            ->get();

        return view('owner.kelola_pembayaran', compact('data'));
    }

    /**
     * Memperbarui status pembayaran.
     *
     * COD:
     * Belum Bayar -> Pembayaran Berhasil
     *
     * Transfer:
     * Menunggu Pembayaran -> Pembayaran Berhasil
     *
     * Pembayaran Berhasil merupakan status final.
     */
    public function update(Request $request)
    {
        $this->authorizeOwner();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'id_pesanan' => [
                'required',
                'integer',
                'min:1',
                'exists:tb_pembayaran,id_pesanan',
            ],

            'status_pembayaran' => [
                'required',
                'string',
                Rule::in([
                    'Belum Bayar',
                    'Menunggu Pembayaran',
                    'Pembayaran Berhasil',
                ]),
            ],
        ], [
            'id_pesanan.required' => 'ID pesanan wajib diisi.',
            'id_pesanan.integer' => 'ID pesanan tidak valid.',
            'id_pesanan.min' => 'ID pesanan tidak valid.',
            'id_pesanan.exists' => 'Data pembayaran tidak ditemukan.',

            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.string' => 'Status pembayaran harus berupa teks.',
            'status_pembayaran.in' => 'Status pembayaran yang dipilih tidak valid.',
        ]);

        try {
            $hasil = DB::transaction(function () use ($validated) {

                /*
                |--------------------------------------------------------------------------
                | 1. AMBIL DAN KUNCI DATA PEMBAYARAN
                |--------------------------------------------------------------------------
                */

                $pembayaran = DB::table('tb_pembayaran')
                    ->where('id_pesanan', $validated['id_pesanan'])
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    return 'not_found';
                }

                $metode = $pembayaran->metode_bayar;
                $statusSaatIni = $pembayaran->status_pembayaran;
                $statusBaru = $validated['status_pembayaran'];

                /*
                |--------------------------------------------------------------------------
                | 2. VALIDASI METODE PEMBAYARAN
                |--------------------------------------------------------------------------
                */

                if ($metode === 'COD') {
                    $statusAwal = 'Belum Bayar';
                } elseif ($metode === 'Transfer') {
                    $statusAwal = 'Menunggu Pembayaran';
                } else {
                    return 'invalid_method';
                }

                /*
                |--------------------------------------------------------------------------
                | 3. CEK STATUS FINAL
                |--------------------------------------------------------------------------
                */

                if ($statusSaatIni === 'Pembayaran Berhasil') {
                    if ($statusBaru === 'Pembayaran Berhasil') {
                        return 'already_final';
                    }

                    return 'final_status';
                }

                /*
                |--------------------------------------------------------------------------
                | 4. VALIDASI STATUS SAAT INI
                |--------------------------------------------------------------------------
                */

                if ($statusSaatIni !== $statusAwal) {
                    return 'invalid_current_status';
                }

                /*
                |--------------------------------------------------------------------------
                | 5. VALIDASI PERUBAHAN STATUS
                |--------------------------------------------------------------------------
                */

                // Status awal boleh dipertahankan.
                if ($statusBaru === $statusAwal) {
                    return 'same_status';
                }

                // Satu-satunya perubahan yang diperbolehkan
                // adalah menuju Pembayaran Berhasil.
                if ($statusBaru !== 'Pembayaran Berhasil') {
                    return 'invalid_transition';
                }

                /*
                |--------------------------------------------------------------------------
                | 6. SIMPAN PERUBAHAN STATUS
                |--------------------------------------------------------------------------
                */

                DB::table('tb_pembayaran')
                    ->where('id_pesanan', $validated['id_pesanan'])
                    ->update([
                        'status_pembayaran' => $statusBaru,
                    ]);

                return 'success';
            });

            /*
            |--------------------------------------------------------------------------
            | PENANGANAN HASIL TRANSAKSI
            |--------------------------------------------------------------------------
            */

            if ($hasil === 'not_found') {
                return redirect()->back()
                    ->with('error', 'Data pembayaran tidak ditemukan.');
            }

            if ($hasil === 'invalid_method') {
                return redirect()->back()
                    ->with('error', 'Metode pembayaran tidak valid.');
            }

            if ($hasil === 'invalid_current_status') {
                return redirect()->back()
                    ->with('error', 'Status pembayaran saat ini tidak sesuai dengan metode pembayaran.');
            }

            if ($hasil === 'invalid_transition') {
                return redirect()->back()
                    ->with('error', 'Perubahan status pembayaran tidak diperbolehkan.');
            }

            if ($hasil === 'final_status') {
                return redirect()->back()
                    ->with('error', 'Pembayaran yang sudah berhasil tidak dapat dikembalikan ke status sebelumnya.');
            }

            if ($hasil === 'already_final') {
                return redirect()->back()
                    ->with('success', 'Pembayaran sudah berhasil dan statusnya tetap terkunci.');
            }

            if ($hasil === 'same_status') {
                return redirect()->back()
                    ->with('info', 'Status pembayaran tidak mengalami perubahan.');
            }

            return redirect()->back()
                ->with('success', 'Status pembayaran berhasil diperbarui.');

        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui status pembayaran.');
        }
    }
}
