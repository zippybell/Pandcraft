<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PandCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex justify-between items-center px-5 md:px-10 py-5 bg-white shadow">

        <h1 class="text-2xl font-bold text-green-500">
            Checkout
        </h1>

        <a href="{{ url('/pembeli/katalog') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">
            Kembali
        </a>

    </div>

    @php
        $namaLama = old('nama', $namaPembeli ?? '');
        $noHpLama = old('no_hp', $noHp ?? '');
        $alamatLama = old('alamat', '');
        $metodeLama = old('metode', 'COD');

        if (!is_string($namaLama)) {
            $namaLama = '';
        }

        if (!is_string($noHpLama)) {
            $noHpLama = '';
        }

        if (!is_string($alamatLama)) {
            $alamatLama = '';
        }

        if (!is_string($metodeLama) || !in_array($metodeLama, ['COD', 'Transfer'], true)) {
            $metodeLama = 'COD';
        }
    @endphp

    <div class="max-w-6xl mx-auto mt-10 px-5 grid md:grid-cols-2 gap-10 pb-20">

        <!-- FORM DATA PEMBELI -->
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-lg font-bold mb-4">
                Data Pembeli
            </h2>

            <form action="{{ route('proses.pesanan') }}" method="POST" id="formCheckout">

                @csrf

                <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                <input type="hidden" name="jumlah" value="{{ $jumlah }}">

                <!-- Pesan Kesalahan -->
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-200 text-red-700 p-3 rounded-lg mb-4 text-sm"
                        role="alert">

                        <p class="font-semibold mb-2">
                            Periksa kembali data yang dimasukkan:
                        </p>

                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <!-- Nama Lengkap -->
                <label for="nama" class="text-sm font-medium">
                    Nama Lengkap
                </label>

                <input type="text" id="nama" name="nama" value="{{ $namaLama }}" required minlength="1"
                    maxlength="50" autocomplete="name" placeholder="Masukkan nama lengkap"
                    class="w-full border p-2 rounded mb-1 focus:ring-2 focus:ring-green-400 outline-none">

                @error('nama')
                    <p class="text-xs text-red-600 mb-3" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                <!-- Nomor HP -->
                <label for="no_hp" class="text-sm font-medium">
                    No HP
                </label>

                <input type="tel" id="no_hp" name="no_hp" value="{{ $noHpLama }}" required minlength="10"
                    maxlength="15" pattern="[0-9]{10,15}" inputmode="numeric" autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                    class="w-full border p-2 rounded mb-1 focus:ring-2 focus:ring-green-400 outline-none">

                <p class="text-xs text-gray-500 mb-1">
                    Masukkan 10 sampai 15 digit angka tanpa spasi atau tanda baca.
                </p>

                @error('no_hp')
                    <p class="text-xs text-red-600 mb-3" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                <!-- Alamat -->
                <label for="alamat" class="text-sm font-medium">
                    Alamat Pengiriman
                </label>

                <textarea id="alamat" name="alamat" required minlength="5" maxlength="255" rows="4"
                    autocomplete="street-address" placeholder="Masukkan alamat lengkap pengiriman"
                    class="w-full border p-2 rounded mb-1 focus:ring-2 focus:ring-green-400 outline-none resize-y">{{ $alamatLama }}</textarea>

                <p class="text-xs text-gray-500 mb-1">
                    Alamat harus terdiri dari 5 sampai 255 karakter.
                </p>

                @error('alamat')
                    <p class="text-xs text-red-600 mb-3" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                <!-- Metode Pembayaran -->
                <h2 class="text-lg font-bold mt-5 mb-3">
                    Pembayaran
                </h2>

                <label for="metode" class="text-sm font-medium">
                    Pilih Metode Pembayaran
                </label>

                <select id="metode" name="metode" required
                    class="w-full border p-2 rounded mb-1 focus:ring-2 focus:ring-green-400 outline-none">

                    <option value="COD" {{ $metodeLama === 'COD' ? 'selected' : '' }}>
                        COD (Bayar di Tempat)
                    </option>

                    <option value="Transfer" {{ $metodeLama === 'Transfer' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>

                </select>

                @error('metode')
                    <p class="text-xs text-red-600 mb-3" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full mt-4 bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition-colors">

                    Bayar Sekarang

                </button>

            </form>

        </div>

        <!-- RINGKASAN PESANAN -->
        <div class="bg-white p-6 rounded-xl shadow self-start">

            <h2 class="text-lg font-bold mb-4">
                Ringkasan Pesanan
            </h2>

            <div class="flex items-center gap-4 mb-4">

                @if (!empty($produk->gambar))
                    <img src="{{ rtrim(config('filesystems.disks.s3.url'), '/') . '/gambar_produk/' . basename($produk->gambar) }}"
                        alt="{{ $produk->nama_produk }}"
                        class="w-20 h-20 object-cover rounded shadow-sm">
                @else
                    <div class="w-20 h-20 bg-gray-100 rounded shadow-sm flex items-center justify-center text-gray-400">
                        <span class="text-xs">Tidak ada foto</span>
                    </div>
                @endif

                <div class="min-w-0">
                    <p class="font-semibold break-words">
                        {{ $produk->nama_produk }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Qty: {{ $jumlah }}
                    </p>
                </div>

                <div class="ml-auto font-semibold whitespace-nowrap">
                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                </div>

            </div>

            <hr class="my-4">

            <!-- Subtotal -->
            <div class="flex justify-between text-sm mb-2">

                <span>Subtotal</span>

                <span>
                    Rp {{ number_format((float) $subtotal, 0, ',', '.') }}
                </span>

            </div>

            <!-- Ongkir -->
            <div class="flex justify-between text-sm mb-2">

                <span>Ongkir</span>

                <span>
                    Rp {{ number_format((float) $ongkir, 0, ',', '.') }}
                </span>

            </div>

            <hr class="my-3 border-dashed">

            <!-- Total -->
            <div class="flex justify-between text-lg font-bold">

                <span>Total</span>

                <span class="text-orange-500">
                    Rp {{ number_format((float) $total, 0, ',', '.') }}
                </span>

            </div>

            <p class="text-xs text-gray-400 mt-4">
                Pastikan data penerima dan alamat pengiriman sudah benar sebelum melanjutkan pesanan.
            </p>

        </div>

    </div>

</body>

</html>
