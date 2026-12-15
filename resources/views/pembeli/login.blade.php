<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pembeli - PandCraft</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            light: '#f0fdf4',
                            DEFAULT: '#2e7d32',
                            dark: '#1b4332',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body
    class="font-sans bg-brand-light bg-[url('/images/ok.jpeg')] bg-cover bg-center bg-no-repeat min-h-screen flex flex-col items-center justify-center text-gray-800 p-6">

    <div
        class="bg-white p-10 md:p-12 w-full max-w-md rounded-3xl shadow-xl border border-green-50 relative overflow-hidden">

        <div class="absolute -top-10 -right-10 w-32 h-32 bg-green-50 rounded-full blur-2xl opacity-70"></div>

        <div class="text-center mb-10 relative z-10">

            <div class="text-4xl font-serif font-bold text-brand-dark mb-2">
                PandCraft<span class="text-brand">.</span>
            </div>

            <h2 class="text-gray-500 font-medium">
                Portal Akses
                <span class="text-brand font-semibold">Pembeli</span>
            </h2>

        </div>

        {{-- Pesan Error --}}
        @if (session('error'))
            <div role="alert" class="mb-4 bg-red-100 text-red-700 p-3 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pesan Berhasil --}}
        @if (session('success'))
            <div role="status" class="mb-4 bg-green-100 text-green-700 p-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Validasi Umum --}}
        @if ($errors->any())
            <div role="alert" class="mb-4 bg-red-50 text-red-700 p-4 rounded-xl text-sm">
                <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan.</p>

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/pembeli/login') }}" class="relative z-10 space-y-5">

            @csrf

            {{-- EMAIL --}}
            <div>

                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat Email
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-regular fa-envelope"></i>
                    </div>

                    <input type="email" id="email" name="email"
                        value="{{ old('email', is_string(request()->cookie('remember_buyer_email')) ? request()->cookie('remember_buyer_email') : '') }}"
                        placeholder="Masukkan alamat email Anda" maxlength="255" autocomplete="username" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">

                </div>

                @error('email')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- PASSWORD --}}
            <div>

                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Kata Sandi
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi"
                        autocomplete="current-password" maxlength="255" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">

                </div>

                @error('password')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- REMEMBER ME --}}
            <div class="flex items-center">

                <input type="checkbox" id="remember" name="remember" value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="w-4 h-4 text-brand bg-gray-100 border-gray-300 rounded focus:ring-brand focus:ring-2 accent-brand cursor-pointer">

                <label for="remember" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">
                    Ingat Saya (Remember Me)
                </label>

            </div>

            {{-- TOMBOL LOGIN --}}
            <button type="submit"
                class="w-full py-3.5 mt-4 bg-brand text-white font-medium rounded-xl hover:bg-brand-dark transition shadow-lg shadow-green-200">
                Masuk ke Dashboard
            </button>

        </form>

        {{-- LINK REGISTRASI --}}
        <div class="mt-6 text-center relative z-10">

            <p class="text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ url('/pembeli/daftar') }}"
                    class="font-semibold text-brand hover:text-brand-dark transition">
                    Daftar sekarang
                </a>
            </p>

        </div>

        {{-- KEMBALI KE BERANDA --}}
        <div class="mt-6 text-center relative z-10">

            <a href="{{ url('/') }}"
                class="text-sm font-medium text-gray-500 hover:text-brand transition flex items-center justify-center gap-2">
                Kembali ke Beranda
            </a>

        </div>

    </div>

</body>

</html>
