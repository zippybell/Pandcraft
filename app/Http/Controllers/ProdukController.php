<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Traits\ActivityLogTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ProdukController extends Controller
{
    use ActivityLogTrait;

    /**
     * Memastikan pengguna sudah login.
     */
    private function checkLogin(): bool
    {
        return Session::has('user') && Session::has('role');
    }

    /**
     * Mengambil role pengguna.
     */
    private function getRole(): ?string
    {
        return Session::get('role');
    }

    /**
     * Memastikan pengguna memiliki hak pengelolaan produk.
     */
    private function checkProductAccess(): bool
    {
        return $this->checkLogin()
            && in_array($this->getRole(), ['admin', 'pemilik'], true);
    }

    /**
     * Memastikan ID berupa bilangan bulat positif.
     */
    private function validateProductId($id): int
    {
        $validatedId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($validatedId === false) {
            abort(404, 'Produk tidak ditemukan.');
        }

        return $validatedId;
    }

    /**
     * Menentukan halaman login berdasarkan URL.
     */
    private function getLoginRoute(Request $request): string
    {
        return $request->is('admin/*') || $request->is('admin')
            ? '/admin/login'
            : '/owner/login';
    }

    /**
     * Menentukan tampilan berdasarkan role.
     */
    private function getViewByRole(): string
    {
        return $this->getRole() === 'admin'
            ? 'admin.kelola_produk'
            : 'owner.kelola_produk';
    }

    /**
     * Mendapatkan lokasi gambar berdasarkan nama file.
     * basename mencegah manipulasi path.
     */
    private function getImagePath(string $filename): string
    {
        return storage_path(
            'app/public/gambar_produk/' . basename($filename)
        );
    }

    /**
     * Menyimpan gambar produk dengan nama acak.
     */
    private function uploadProductImage($file): string
    {
        if (!$file || !$file->isValid()) {
            throw new \RuntimeException(
                'File gambar tidak valid atau gagal diunggah.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PEMERIKSAAN MIME TYPE
        |--------------------------------------------------------------------------
        */

        $mimeType = $file->getMimeType();

        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
        ];

        if (!isset($allowedMimeTypes[$mimeType])) {
            throw new \RuntimeException(
                'Jenis file gambar tidak diperbolehkan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PEMERIKSAAN ISI FILE GAMBAR
        |--------------------------------------------------------------------------
        */

        $imageInfo = @getimagesize($file->getRealPath());

        if (
            $imageInfo === false ||
            !isset($imageInfo['mime']) ||
            $imageInfo['mime'] !== $mimeType
        ) {
            throw new \RuntimeException(
                'Isi file tidak sesuai dengan format gambar.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PENYIMPANAN GAMBAR
        |--------------------------------------------------------------------------
        */

        $folderGambar = storage_path('app/public/gambar_produk');

        if (!File::exists($folderGambar)) {
                File::makeDirectory($folderGambar, 0775, true);
            }

        if (!File::isDirectory($folderGambar) || !is_writable($folderGambar)) {
            throw new \RuntimeException(
                'Folder penyimpanan gambar tidak tersedia.'
            );
        }

        // Nama file acak dan ekstensi ditentukan server.
        $namaFile = Str::random(40)
            . '.'
            . $allowedMimeTypes[$mimeType];

        $file->move($folderGambar, $namaFile);

        return $namaFile;
    }

    /**
     * Menghapus gambar produk jika file tersedia.
     */
    private function deleteProductImage(?string $filename): void
    {
        if (empty($filename)) {
            return;
        }

        $path = $this->getImagePath($filename);

        if (File::exists($path) && File::isFile($path)) {
            File::delete($path);
        }
    }

    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request)
    {
        if (!$this->checkLogin()) {
            return redirect($this->getLoginRoute($request));
        }

        if (!$this->checkProductAccess()) {
            abort(403, 'Anda tidak memiliki izin mengakses halaman ini.');
        }

        $data = Produk::all();
        $edit = null;

        return view($this->getViewByRole(), compact('data', 'edit'));
    }

    /**
     * Menyimpan produk baru atau memperbarui produk.
     */
    public function simpan(Request $request)
    {
        if (!$this->checkLogin()) {
            return redirect($this->getLoginRoute($request));
        }

        if (!$this->checkProductAccess()) {
            abort(403, 'Anda tidak memiliki izin mengelola produk.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'id_produk' => [
                'nullable',
                'integer',
                'min:1',
                'exists:tb_produk,id_produk'
            ],

            'nama_produk' => [
                'required',
                'string',
                'max:50'
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0'
            ],

            'status_produk' => [
                'required',
                'string',
                'in:Tersedia,Tidak Tersedia'
            ],

            'stok' => [
                'required_if:status_produk,Tersedia',
                'nullable',
                'integer',
                'min:0'
            ],

            'gambar' => [
                'nullable',
                'file',
                'image',
                'mimes:jpeg,jpg,png,gif',
                'mimetypes:image/jpeg,image/png,image/gif',
                'max:5120'
            ],

        ], [
            'id_produk.integer' => 'ID produk tidak valid.',
            'id_produk.min' => 'ID produk tidak valid.',
            'id_produk.exists' => 'Produk yang akan diperbarui tidak ditemukan.',

            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 50 karakter.',

            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',

            'status_produk.required' => 'Status produk wajib dipilih.',
            'status_produk.string' => 'Status produk tidak valid.',
            'status_produk.in' => 'Status produk tidak valid.',

            'stok.required_if' => 'Stok wajib diisi jika produk tersedia.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',

            'gambar.file' => 'File gambar tidak valid.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, JPG, PNG, atau GIF.',
            'gambar.mimetypes' => 'Tipe file gambar tidak diperbolehkan.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $fileBaru = null;
        $gambarLama = null;

        $isEdit = !empty($validated['id_produk']);

        try {
            /*
            |--------------------------------------------------------------------------
            | PROSES UPLOAD GAMBAR
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('gambar')) {
                $fileBaru = $this->uploadProductImage(
                    $request->file('gambar')
                );
            }

            /*
            |--------------------------------------------------------------------------
            | TRANSAKSI DATABASE
            |--------------------------------------------------------------------------
            */

            $produk = DB::transaction(function () use (
                $validated,
                $isEdit,
                $fileBaru,
                &$gambarLama
            ) {
                if ($isEdit) {
                    $produk = Produk::lockForUpdate()
                        ->find($validated['id_produk']);

                    if (!$produk) {
                        throw new \RuntimeException(
                            'Produk tidak ditemukan.'
                        );
                    }
                } else {
                    $produk = new Produk();
                }

                $oldData = $isEdit
                    ? $produk->getAttributes()
                    : [];

                $gambarLama = $produk->gambar;

                $produk->nama_produk = $validated['nama_produk'];
                $produk->harga = $validated['harga'];
                $produk->status_produk = $validated['status_produk'];

                $produk->stok = $validated['status_produk'] === 'Tidak Tersedia'
                    ? 0
                    : $validated['stok'];

                // Pertahankan gambar lama jika tidak ada gambar baru.
                if ($fileBaru !== null) {
                    $produk->gambar = $fileBaru;
                }

                $produk->save();

                /*
                |--------------------------------------------------------------------------
                | ACTIVITY LOG
                |--------------------------------------------------------------------------
                */

                if ($isEdit) {
                    $this->logUpdate(
                        'tb_produk',
                        $produk->id_produk,
                        $oldData,
                        $produk->getAttributes()
                    );
                } else {
                    $this->logCreate(
                        'tb_produk',
                        $produk->id_produk,
                        $produk->getAttributes()
                    );
                }

                return $produk;
            });

            /*
            |--------------------------------------------------------------------------
            | HAPUS GAMBAR LAMA SETELAH TRANSAKSI BERHASIL
            |--------------------------------------------------------------------------
            */

            if (
                $fileBaru !== null &&
                !empty($gambarLama) &&
                $gambarLama !== $fileBaru
            ) {
                $this->deleteProductImage($gambarLama);
            }

            return redirect()->back()->with(
                'success',
                $isEdit
                    ? 'Data produk berhasil diperbarui.'
                    : 'Produk berhasil ditambahkan.'
            );

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | PEMBERSIHAN FILE JIKA PENYIMPANAN GAGAL
            |--------------------------------------------------------------------------
            */

            if ($fileBaru !== null) {
                try {
                    $this->deleteProductImage($fileBaru);
                } catch (Throwable $fileError) {
                    report($fileError);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | CATAT KESALAHAN
            |--------------------------------------------------------------------------
            */

            try {
                $this->logActivity(
                    'SAVE_FAILED',
                    'tb_produk',
                    $validated['id_produk'] ?? null,
                    [
                        'reason' => $e->getMessage(),
                        'user_id' => Session::get('user_id'),
                    ]
                );
            } catch (Throwable $logError) {
                report($logError);
            }

            report($e);

            return redirect()->back()
                ->withErrors([
                    'error' => 'Gagal menyimpan produk. Silakan periksa data dan coba kembali.'
                ])
                ->withInput($request->except('gambar'));
        }
    }

    /**
     * Menghapus produk.
     * Hanya Owner (pemilik) yang diperbolehkan.
     */
    public function hapus($id)
    {
        if (!$this->checkLogin()) {
            return redirect('/owner/login');
        }

        if ($this->getRole() !== 'pemilik') {
            abort(403, 'Hanya Owner yang dapat menghapus produk.');
        }

        $id = $this->validateProductId($id);

        $gambarLama = null;

        try {
            DB::transaction(function () use ($id, &$gambarLama) {

                $produk = Produk::lockForUpdate()->find($id);

                if (!$produk) {
                    throw new \RuntimeException(
                        'Produk tidak ditemukan.'
                    );
                }

                $deletedData = $produk->getAttributes();

                $gambarLama = $produk->gambar;

                $produk->delete();

                $this->logDelete(
                    'tb_produk',
                    $id,
                    $deletedData
                );
            });

            // Hapus gambar setelah penghapusan database berhasil.
            if (!empty($gambarLama)) {
                $this->deleteProductImage($gambarLama);
            }

            return redirect()->back()->with(
                'success',
                'Produk berhasil dihapus.'
            );

        } catch (Throwable $e) {

            try {
                $this->logActivity(
                    'DELETE_FAILED',
                    'tb_produk',
                    $id,
                    [
                        'reason' => $e->getMessage(),
                        'user_id' => Session::get('user_id'),
                    ]
                );
            } catch (Throwable $logError) {
                report($logError);
            }

            report($e);

            return redirect()->back()->with(
                'error',
                'Gagal menghapus produk. Silakan coba kembali.'
            );
        }
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit($id)
    {
        $request = request();

        if (!$this->checkLogin()) {
            return redirect($this->getLoginRoute($request));
        }

        if (!$this->checkProductAccess()) {
            abort(403, 'Anda tidak memiliki izin mengedit produk.');
        }

        $id = $this->validateProductId($id);

        $data = Produk::all();

        $edit = Produk::findOrFail($id);

        return view(
            $this->getViewByRole(),
            compact('data', 'edit')
        );
    }
}
