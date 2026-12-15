<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembeli - PandCraft</title>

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
    class="font-sans bg-brand-light bg-[url('/images/ok.jpeg')] bg-cover bg-center bg-no-repeat min-h-screen flex items-center justify-center text-gray-800 p-6">

    <div
        class="bg-white p-8 md:p-10 w-full max-w-md rounded-3xl shadow-xl border border-green-50 relative overflow-hidden">

        <div class="absolute -top-10 -right-10 w-32 h-32 bg-green-50 rounded-full blur-2xl opacity-70"></div>

        <div class="text-center mb-8 relative z-10">

            <div class="text-4xl font-serif font-bold text-brand-dark mb-2">
                PandCraft<span class="text-brand">.</span>
            </div>

            <h2 class="text-gray-500 font-medium">
                Buat Akun
                <span class="text-brand font-semibold">Pembeli</span>
            </h2>

            <p class="text-sm text-gray-400 mt-2">
                Daftar untuk mulai berbelanja kerajinan PandCraft.
            </p>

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

        {{-- Ringkasan Error Validasi --}}
        @if ($errors->any())
            <div role="alert" class="mb-4 bg-red-50 text-red-700 p-3 rounded-xl text-sm">
                <p class="font-semibold mb-1">Periksa kembali data berikut:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pembeli.register.process') }}" class="relative z-10 space-y-4">

            @csrf

            {{-- NAMA LENGKAP --}}
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap
                </label>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-regular fa-user"></i>
                    </div>

                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap" maxlength="50" autocomplete="name" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">
                </div>

                @error('nama')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat Email
                </label>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-regular fa-envelope"></i>
                    </div>

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="contoh@email.com" maxlength="255" autocomplete="email" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">
                </div>

                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- NOMOR HP --}}
            <div>
                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                    Nomor HP
                </label>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                        placeholder="08xxxxxxxxxx" maxlength="15" minlength="10" pattern="[0-9]{10,15}"
                        inputmode="numeric" autocomplete="tel" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">
                </div>

                @error('no_hp')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-400 mt-1">
                    Masukkan 10–15 digit angka tanpa spasi atau tanda baca.
                </p>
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

                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                        minlength="8" maxlength="255" autocomplete="new-password" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">
                </div>

                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Konfirmasi Kata Sandi
                </label>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Masukkan ulang kata sandi" minlength="8" maxlength="255"
                        autocomplete="new-password" required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-gray-50 focus:bg-white text-gray-700">
                </div>
            </div>

            {{-- TOMBOL DAFTAR --}}
            <button type="submit"
                class="w-full py-3.5 mt-3 bg-brand text-white font-medium rounded-xl hover:bg-brand-dark transition shadow-lg shadow-green-200">
                Daftar Sekarang
            </button>

        </form>

        {{-- LINK LOGIN --}}
        <div class="mt-6 text-center relative z-10">
            <p class="text-sm text-gray-500">
                Sudah punya akun?
                <a href="{{ route('pembeli.login') }}"
                    class="font-semibold text-brand hover:text-brand-dark transition">
                    Masuk sekarang
                </a>
            </p>
        </div>

        {{-- KEMBALI KE BERANDA --}}
        <div class="mt-5 text-center relative z-10">
            <a href="{{ url('/') }}"
                class="text-sm font-medium text-gray-500 hover:text-brand transition inline-flex items-center gap-2">
                Kembali ke Beranda
            </a>
        </div>

    </div>

</body>

</html>
