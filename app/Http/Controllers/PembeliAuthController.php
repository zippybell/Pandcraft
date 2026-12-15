<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class PembeliAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NORMALISASI EMAIL
    |--------------------------------------------------------------------------
    */

    /**
     * Normalisasi email dengan aman.
     * Input selain string tidak diproses agar tidak menyebabkan TypeError.
     */
    private function normalizeEmail(Request $request): void
    {
        $email = $request->input('email');

        if (is_string($email)) {
            $request->merge([
                'email' => strtolower(trim($email))
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN REGISTRASI
    |--------------------------------------------------------------------------
    */

    public function showRegister(Request $request)
    {
        $role = $request->session()->get('role');

        if ($role === 'pembeli') {
            return redirect('/pembeli/katalog');
        }

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($role === 'pemilik') {
            return redirect('/owner/dashboard');
        }

        return view('pembeli.register');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTRASI PEMBELI
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        // Normalisasi email sebelum validasi.
        $this->normalizeEmail($request);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50'
            ],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:tb_user,email'
            ],

            'no_hp' => [
                'required',
                'string',
                'regex:/^[0-9]{10,15}$/'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],

        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 50 karakter.',

            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',

            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.string' => 'Nomor HP tidak valid.',
            'no_hp.regex' => 'Nomor HP harus terdiri dari 10 sampai 15 angka.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        try {
            DB::table('tb_user')->insert([
                'id_user' => (string) Str::uuid(),
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'password' => Hash::make($validated['password']),
                'role' => 'pembeli',
                'remember_token' => null,
            ]);

            return redirect('/pembeli/login')
                ->with(
                    'success',
                    'Registrasi berhasil! Silakan login menggunakan akun Anda.'
                );

        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return back()
                ->withInput($request->only('nama', 'email', 'no_hp'))
                ->with('error', 'Registrasi gagal. Silakan coba kembali.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */

    public function showLogin(Request $request)
    {
        $role = $request->session()->get('role');

        if ($role === 'pembeli') {
            return redirect('/pembeli/katalog');
        }

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($role === 'pemilik') {
            return redirect('/owner/dashboard');
        }

        // Auto login menggunakan Remember Me.
        $token = $request->cookie('remember_buyer_token');

        if ($token) {
            $hashedToken = hash('sha256', $token);

            $pembeli = DB::table('tb_user')
                ->where('remember_token', $hashedToken)
                ->where('role', 'pembeli')
                ->first();

            if ($pembeli) {
                // Buat token baru untuk menggantikan token sebelumnya.
                $newToken = bin2hex(random_bytes(32));

                DB::table('tb_user')
                    ->where('id_user', $pembeli->id_user)
                    ->update([
                        'remember_token' => hash('sha256', $newToken)
                    ]);

                // Regenerasi session.
                $request->session()->regenerate();

                $request->session()->put([
                    'user' => $pembeli->nama,
                    'user_id' => $pembeli->id_user,
                    'role' => 'pembeli'
                ]);

                Cookie::queue('remember_buyer_token', $newToken, 43200);

                return redirect('/pembeli/katalog');
            }

            // Token tidak valid.
            Cookie::queue(Cookie::forget('remember_buyer_token'));
            Cookie::queue(Cookie::forget('remember_buyer_email'));
        }

        return view('pembeli.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        // Normalisasi email sebelum validasi.
        $this->normalizeEmail($request);

        $request->validate([
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255'
            ],

            'password' => [
                'required',
                'string'
            ]

        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email tidak valid.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.'
        ]);

        $email = $request->input('email');

        // Cari akun pembeli berdasarkan email.
        $pembeli = DB::table('tb_user')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->where('role', 'pembeli')
            ->first();

        // Verifikasi password menggunakan Laravel Hash.
        if (!$pembeli || !Hash::check($request->password, $pembeli->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Login gagal! Email atau kata sandi salah.');
        }

        // Regenerasi session setelah autentikasi berhasil.
        $request->session()->regenerate();

        // Simpan identitas pembeli ke session.
        $request->session()->put([
            'user' => $pembeli->nama,
            'user_id' => $pembeli->id_user,
            'role' => 'pembeli'
        ]);

        // Proses Remember Me.
        if ($request->boolean('remember')) {

            $token = bin2hex(random_bytes(32));

            // Simpan hash token ke database.
            DB::table('tb_user')
                ->where('id_user', $pembeli->id_user)
                ->update([
                    'remember_token' => hash('sha256', $token)
                ]);

            // Simpan token asli ke cookie.
            Cookie::queue('remember_buyer_token', $token, 43200);

            // Simpan email untuk pengisian otomatis.
            Cookie::queue('remember_buyer_email', $email, 43200);

        } else {

            // Hapus token lama jika Remember Me tidak dipilih.
            DB::table('tb_user')
                ->where('id_user', $pembeli->id_user)
                ->update([
                    'remember_token' => null
                ]);

            Cookie::queue(Cookie::forget('remember_buyer_token'));
            Cookie::queue(Cookie::forget('remember_buyer_email'));
        }

        return redirect('/pembeli/katalog')
            ->with('login_success', true);
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        return view('pembeli.katalog');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        $userId = $request->session()->get('user_id');

        // Hapus Remember Token pembeli.
        if ($userId) {
            DB::table('tb_user')
                ->where('id_user', $userId)
                ->where('role', 'pembeli')
                ->update([
                    'remember_token' => null
                ]);
        }

        // Hapus session dan regenerasi CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Hapus cookie Remember Me.
        Cookie::queue(Cookie::forget('remember_buyer_token'));
        Cookie::queue(Cookie::forget('remember_buyer_email'));

        return redirect('/pembeli/login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
