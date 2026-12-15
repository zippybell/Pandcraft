<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat menjalankan proses Admin.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            session()->has('user_id') &&
            session('user') &&
            session('role') === 'admin',
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Menampilkan dashboard Admin.
     */
    public function index()
    {
        $this->authorizeAdmin();

        return view('admin.dashboard');
    }

    /**
     * Menampilkan daftar pesanan.
     */
    public function pesanan()
    {
        $this->authorizeAdmin();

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
                'p.total_harga',
                'p.status_pesanan',
                'pb.nama_pembeli',
                'pr.nama_produk',
                'pay.status_pembayaran',
                'pay.metode_bayar'
            )
            ->orderByDesc('p.id_pesanan')
            ->get();

        return view('admin.pesanan', compact('data'));
    }

    /**
     * Statistik/Grafik: Top 10 Produk Terlaris.
     */
    public function grafik()
    {
        $this->authorizeAdmin();

        $data = DB::table('tb_detail_pesanan as d')
            ->join(
                'tb_produk as p',
                'd.id_produk',
                '=',
                'p.id_produk'
            )
            ->select(
                'p.id_produk',
                'p.nama_produk',
                DB::raw('SUM(d.jumlah) as total_terjual')
            )
            ->where('d.jumlah', '>', 0)
            ->groupBy('p.id_produk', 'p.nama_produk')
            ->orderByDesc('total_terjual')
            ->orderBy('p.nama_produk', 'asc')
            ->limit(10)
            ->get();

        return view('admin.grafik', compact('data'));
    }

    /**
     * Memperbarui status pesanan.
     *
     * Alur status:
     * Menunggu -> Dikirim -> Selesai.
     */
    public function updateStatus(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'id' => [
                'required',
                'integer',
                'min:1',
                'exists:tb_pesanan,id_pesanan',
            ],

            'status' => [
                'required',
                'string',
                Rule::in([
                    'Menunggu',
                    'Dikirim',
                    'Selesai',
                ]),
            ],
        ], [
            'id.required' => 'ID pesanan wajib diisi.',
            'id.integer' => 'ID pesanan tidak valid.',
            'id.min' => 'ID pesanan tidak valid.',
            'id.exists' => 'Data pesanan tidak ditemukan.',

            'status.required' => 'Status pesanan wajib dipilih.',
            'status.string' => 'Status pesanan harus berupa teks.',
            'status.in' => 'Status pesanan yang dipilih tidak valid.',
        ]);

        try {
            $hasil = DB::transaction(function () use ($validated) {

                $pesanan = DB::table('tb_pesanan')
                    ->where('id_pesanan', $validated['id'])
                    ->lockForUpdate()
                    ->first();

                if (!$pesanan) {
                    return 'not_found';
                }

                $statusSekarang = $pesanan->status_pesanan;
                $statusBaru = $validated['status'];

                // Status yang sama tidak memerlukan perubahan.
                if ($statusSekarang === $statusBaru) {
                    return 'same_status';
                }

                // Transisi status hanya boleh berjalan berurutan.
                $transisiDiizinkan = [
                    'Menunggu' => 'Dikirim',
                    'Dikirim' => 'Selesai',
                ];

                if (
                    !isset($transisiDiizinkan[$statusSekarang]) ||
                    $transisiDiizinkan[$statusSekarang] !== $statusBaru
                ) {
                    return 'invalid_transition';
                }

                DB::table('tb_pesanan')
                    ->where('id_pesanan', $validated['id'])
                    ->update([
                        'status_pesanan' => $statusBaru,
                    ]);

                return 'success';
            });

            if ($hasil === 'not_found') {
                return redirect()->back()
                    ->with('error', 'Data pesanan tidak ditemukan.');
            }

            if ($hasil === 'invalid_transition') {
                return redirect()->back()
                    ->with('error', 'Perubahan status pesanan tidak sesuai urutan.');
            }

            if ($hasil === 'same_status') {
                return redirect()->back()
                    ->with('info', 'Status pesanan tidak mengalami perubahan.');
            }

            return redirect()->back()
                ->with('success', 'Status pesanan berhasil diperbarui!');

        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui status pesanan.');
        }
    }

    /**
     * Memperbarui status pembayaran.
     *
     * Status pembayaran berhasil bersifat final dan tidak dapat
     * dikembalikan ke status sebelumnya.
     */
    public function updatePembayaran(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'id' => [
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
            'id.required' => 'ID pesanan wajib diisi.',
            'id.integer' => 'ID pesanan tidak valid.',
            'id.min' => 'ID pesanan tidak valid.',
            'id.exists' => 'Data pembayaran tidak ditemukan.',

            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.string' => 'Status pembayaran harus berupa teks.',
            'status_pembayaran.in' => 'Status pembayaran yang dipilih tidak valid.',
        ]);

        try {
            $hasil = DB::transaction(function () use ($validated) {

                $pembayaran = DB::table('tb_pembayaran')
                    ->where('id_pesanan', $validated['id'])
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    return 'not_found';
                }

                $statusSekarang = $pembayaran->status_pembayaran;
                $statusBaru = $validated['status_pembayaran'];
                $metode = $pembayaran->metode_bayar;

                // Status pembayaran yang sudah berhasil bersifat final.
                if ($statusSekarang === 'Pembayaran Berhasil') {
                    if ($statusBaru === $statusSekarang) {
                        return 'same_status';
                    }

                    return 'final_locked';
                }

                // Menentukan status awal berdasarkan metode pembayaran.
                if ($metode === 'COD') {
                    $statusAwal = 'Belum Bayar';
                } elseif ($metode === 'Transfer') {
                    $statusAwal = 'Menunggu Pembayaran';
                } else {
                    return 'invalid_method';
                }

                // Pastikan status saat ini sesuai metode pembayaran.
                if ($statusSekarang !== $statusAwal) {
                    return 'invalid_current_status';
                }

                // Pembayaran hanya boleh berubah dari status awal
                // menjadi Pembayaran Berhasil.
                if ($statusBaru === $statusSekarang) {
                    return 'same_status';
                }

                if ($statusBaru !== 'Pembayaran Berhasil') {
                    return 'invalid_transition';
                }

                DB::table('tb_pembayaran')
                    ->where('id_pesanan', $validated['id'])
                    ->update([
                        'status_pembayaran' => $statusBaru,
                    ]);

                return 'success';
            });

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

            if ($hasil === 'final_locked') {
                return redirect()->back()
                    ->with('error', 'Pembayaran yang sudah berhasil tidak dapat diubah kembali.');
            }

            if ($hasil === 'invalid_transition') {
                return redirect()->back()
                    ->with('error', 'Perubahan status pembayaran tidak diperbolehkan.');
            }

            if ($hasil === 'same_status') {
                return redirect()->back()
                    ->with('info', 'Status pembayaran tidak mengalami perubahan.');
            }

            return redirect()->back()
                ->with('success', 'Status pembayaran berhasil diperbarui!');

        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui status pembayaran.');
        }
    }

    /**
     * Menampilkan detail seluruh pesanan untuk Admin.
     */
    public function lihatPesanan()
    {
        $this->authorizeAdmin();

        $pesanan = DB::table('tb_pesanan as p')
            ->join(
                'tb_pembeli as pb',
                'p.id_pembeli',
                '=',
                'pb.id_pembeli'
            )
            ->leftJoin(
                'tb_detail_pesanan as d',
                'p.id_pesanan',
                '=',
                'd.id_pesanan'
            )
            ->leftJoin(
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
                'p.total_harga',
                'p.status_pesanan',
                'pb.nama_pembeli',
                'pr.nama_produk',
                'd.jumlah',
                'pay.status_pembayaran'
            )
            ->orderByRaw(
                "CASE WHEN p.status_pesanan = 'Selesai' THEN 1 ELSE 0 END"
            )
            ->orderByDesc('p.id_pesanan')
            ->get()
            ->groupBy('id_pesanan');

        return view('admin.lihat_pesananadmin', compact('pesanan'));
    }
}
