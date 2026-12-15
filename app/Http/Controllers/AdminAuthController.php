<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class AdminAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER REMEMBER TOKEN
    |--------------------------------------------------------------------------
    */

    private function isValidRememberToken($token): bool
    {
        return is_string($token)
            && preg_match('/\A[a-f0-9]{64}\z/i', $token) === 1;
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */

    public function showLoginForm(Request $request)
    {
        $role = $request->session()->get('role');

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($role === 'pemilik') {
            return redirect('/owner/dashboard');
        }

        if ($role === 'pembeli') {
            return redirect('/pembeli/katalog');
        }

        // Auto login menggunakan Remember Me.
        $token = $request->cookie('remember_admin_token');

        if ($this->isValidRememberToken($token)) {
            $hashedToken = hash('sha256', $token);

            $admin = DB::table('tb_user')
                ->where('remember_token', $hashedToken)
                ->where('role', 'admin')
                ->first();

            if ($admin) {
                // Rotasi token untuk mencegah penggunaan ulang token lama.
                $newToken = bin2hex(random_bytes(32));

                $updated = DB::table('tb_user')
                    ->where('id_user', $admin->id_user)
                    ->where('role', 'admin')
                    ->where('remember_token', $hashedToken)
                    ->update([
                        'remember_token' => hash('sha256', $newToken)
                    ]);

                // Login hanya dilanjutkan jika token berhasil dirotasi.
                if ($updated === 1) {
                    $request->session()->regenerate();

                    $request->session()->put([
                        'user' => $admin->nama,
                        'user_id' => $admin->id_user,
                        'role' => 'admin'
                    ]);

                    Cookie::queue(
                        'remember_admin_token',
                        $newToken,
                        43200
                    );

                    return redirect('/admin/dashboard');
                }
            }
        }

        // Hapus cookie jika token tidak valid atau tidak ditemukan.
        Cookie::queue(Cookie::forget('remember_admin_token'));
        Cookie::queue(Cookie::forget('remember_admin_email'));

        return view('admin.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email:rfc|max:255',
            'password' => 'required|string|max:255'
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email harus berupa teks.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.max' => 'Kata sandi maksimal 255 karakter.'
        ]);

        $email = strtolower(trim($request->input('email')));
        $password = $request->input('password');

        $admin = DB::table('tb_user')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->where('role', 'admin')
            ->first();

        if (!$admin || !Hash::check($password, $admin->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Login gagal! Email atau kata sandi salah.');
        }

        // Regenerasi session untuk mencegah Session Fixation.
        $request->session()->regenerate();

        $request->session()->put([
            'user' => $admin->nama,
            'user_id' => $admin->id_user,
            'role' => 'admin'
        ]);

        // Remember Me.
        if ($request->boolean('remember')) {
            $token = bin2hex(random_bytes(32));

            DB::table('tb_user')
                ->where('id_user', $admin->id_user)
                ->where('role', 'admin')
                ->update([
                    'remember_token' => hash('sha256', $token)
                ]);

            Cookie::queue(
                'remember_admin_token',
                $token,
                43200
            );

            Cookie::queue(
                'remember_admin_email',
                $email,
                43200
            );
        } else {
            DB::table('tb_user')
                ->where('id_user', $admin->id_user)
                ->where('role', 'admin')
                ->update([
                    'remember_token' => null
                ]);

            Cookie::queue(Cookie::forget('remember_admin_token'));
            Cookie::queue(Cookie::forget('remember_admin_email'));
        }

        return redirect('/admin/dashboard')
            ->with('success', 'Login admin berhasil!');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        $userId = $request->session()->get('user_id');
        $role = $request->session()->get('role');

        // Cabut token berdasarkan session pengguna.
        if ($userId && $role === 'admin') {
            DB::table('tb_user')
                ->where('id_user', $userId)
                ->where('role', 'admin')
                ->update([
                    'remember_token' => null
                ]);
        }

        // Cabut token berdasarkan cookie jika masih tersedia.
        // Berguna ketika session sudah tidak memiliki user_id.
        $token = $request->cookie('remember_admin_token');

        if ($this->isValidRememberToken($token)) {
            DB::table('tb_user')
                ->where('role', 'admin')
                ->where('remember_token', hash('sha256', $token))
                ->update([
                    'remember_token' => null
                ]);
        }

        // Hancurkan session lama dan buat CSRF token baru.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Hapus cookie Remember Me.
        Cookie::queue(Cookie::forget('remember_admin_token'));
        Cookie::queue(Cookie::forget('remember_admin_email'));

        return redirect('/admin/login')
            ->with('success', 'Anda telah logout.');
    }
}
