<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - {{ $produk->nama_produk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    @php
        $stokMaksimum = max(0, (int) $produk->stok);
        $jumlahLama = old('jumlah', 1);

        if (!is_numeric($jumlahLama) || (int) $jumlahLama < 1) {
            $jumlahLama = 1;
        } else {
            $jumlahLama = min((int) $jumlahLama, max(1, $stokMaksimum));
        }

        $produkTersedia = $produk->status_produk === 'Tersedia' && $stokMaksimum > 0;
    @endphp

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-5 md:px-8 py-3 flex justify-between items-center">

            <h1 class="text-xl font-bold text-green-700">
                PandCraft
            </h1>

            <a href="{{ url('/pembeli/katalog') }}"
                class="text-sm text-gray-600 hover:text-green-700 font-medium transition">
                Kembali ke Katalog
            </a>

        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-6xl mx-auto px-5 md:px-8 py-6">

        <!-- Pesan Validasi -->
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-lg p-4" role="alert">

                <p class="font-semibold text-sm mb-2">
                    Terdapat kesalahan pada input:
                </p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-lg p-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-5 bg-green-50 border border-green-200 text-green-700 rounded-lg p-4" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- Detail Produk -->
        <div class="grid md:grid-cols-2 gap-5 items-stretch">

            <!-- Gambar Produk -->
            <div
                class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-center min-h-[300px] md:min-h-[390px]">

                @if (!empty($produk->gambar))
                    <img src="{{ rtrim(config('filesystems.disks.s3.url'), '/') . '/gambar_produk/' . basename($produk->gambar) }}"
                        class="w-full h-[260px] md:h-[320px] object-contain"
                        alt="{{ $produk->nama_produk }}"
                        loading="lazy">
                @else
                    <div class="flex flex-col items-center justify-center text-gray-300">
                        <i class="fa-solid fa-image text-5xl mb-2"></i>
                        <span class="text-sm">Foto produk tidak tersedia</span>
                    </div>
                @endif

            </div>

            <!-- Informasi Produk -->
            <div class="bg-white rounded-xl shadow-sm p-5 md:p-6 min-h-[300px] md:min-h-[390px] flex flex-col">

                <p class="text-xs font-semibold tracking-wide text-green-700 mb-2">
                    PRODUK PANDCRAFT
                </p>

                <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">
                    {{ $produk->nama_produk }}
                </h2>

                <p class="text-sm text-gray-500 leading-relaxed mb-4">
                    Produk kerajinan daun pandan berkualitas yang dibuat
                    dengan keterampilan tangan.
                </p>

                <!-- Harga -->
                <div class="mb-3">

                    <p class="text-xs text-gray-500 mb-1">
                        Harga Produk
                    </p>

                    <p class="text-2xl font-bold text-green-700">
                        Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                    </p>

                </div>

                <!-- Stok -->
                <div class="flex items-center gap-2 mb-4">

                    <span class="w-2 h-2 rounded-full {{ $produkTersedia ? 'bg-green-500' : 'bg-red-500' }}">
                    </span>

                    <p class="text-xs text-gray-500">

                        Status:
                        <span class="font-semibold {{ $produkTersedia ? 'text-green-700' : 'text-red-600' }}">

                            {{ $produkTersedia ? 'Tersedia' : 'Tidak Tersedia' }}

                        </span>

                        <span class="ml-2 font-semibold text-gray-700">
                            ({{ $stokMaksimum }} produk)
                        </span>

                    </p>

                </div>

                <div class="border-t border-gray-100 pt-4">

                    <form action="{{ url('checkout') }}" method="POST" id="formCheckout">

                        @csrf

                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">

                        <!-- Pilih Jumlah -->
                        <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Pembelian
                        </label>

                        <div class="flex items-center gap-2">

                            <!-- Tombol Kurang -->
                            <button type="button" id="btnMinus"
                                class="w-9 h-9 rounded-lg border border-gray-300 text-gray-700 text-lg font-semibold hover:bg-gray-100 transition disabled:opacity-40 disabled:cursor-not-allowed"
                                aria-label="Kurangi jumlah">

                                -
                            </button>

                            <!-- Input Jumlah -->
                            <input type="number" id="jumlah" name="jumlah" value="{{ $jumlahLama }}"
                                min="1" max="{{ $stokMaksimum > 0 ? $stokMaksimum : 1 }}" step="1"
                                inputmode="numeric" required {{ !$produkTersedia ? 'disabled' : '' }}
                                class="w-16 h-9 text-center text-sm border border-gray-300 rounded-lg font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 disabled:bg-gray-100">

                            <!-- Tombol Tambah -->
                            <button type="button" id="btnPlus"
                                class="w-9 h-9 rounded-lg bg-green-600 text-white text-lg font-semibold hover:bg-green-700 transition disabled:opacity-40 disabled:cursor-not-allowed"
                                aria-label="Tambah jumlah">

                                +
                            </button>

                            <span class="text-xs text-gray-400 ml-1">
                                Maks. {{ $stokMaksimum }}
                            </span>

                        </div>

                        @error('jumlah')
                            <p class="text-xs text-red-500 mt-2" role="alert">
                                {{ $message }}
                            </p>
                        @enderror

                        @if (!$produkTersedia)
                            <p class="text-xs text-red-500 mt-2">
                                Produk tidak dapat dibeli karena stok kosong atau produk tidak tersedia.
                            </p>
                        @endif

                        <!-- Tombol Beli -->
                        <button type="submit" id="btnBeli" {{ !$produkTersedia ? 'disabled' : '' }}
                            class="w-full mt-4 bg-green-600 hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white py-2.5 rounded-lg text-sm font-semibold transition shadow-sm">

                            Beli Sekarang

                        </button>

                    </form>

                </div>

                <!-- Keunggulan Produk -->
                <div class="mt-auto pt-4 border-t border-gray-100">

                    <div class="grid grid-cols-3 gap-2 text-center">

                        <div class="text-xs text-gray-500">
                            <span class="block text-green-600 font-bold mb-1">✓</span>
                            Handmade
                        </div>

                        <div class="text-xs text-gray-500">
                            <span class="block text-green-600 font-bold mb-1">✓</span>
                            Bahan Alami
                        </div>

                        <div class="text-xs text-gray-500">
                            <span class="block text-green-600 font-bold mb-1">✓</span>
                            Berkualitas
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Deskripsi Produk -->
        <section class="mt-5 bg-white rounded-xl shadow-sm p-5">

            <h3 class="text-base font-bold text-gray-800 mb-2">
                Deskripsi Produk
            </h3>

            <p class="text-sm text-gray-600 leading-relaxed">
                Produk ini merupakan kerajinan tangan berbahan dasar daun pandan
                yang dibuat dengan teknik anyaman tradisional. Cocok digunakan
                untuk kebutuhan sehari-hari maupun sebagai souvenir.
            </p>

        </section>

    </main>

    <!-- Script Tombol Jumlah -->
    <script>
        const inputJumlah = document.getElementById('jumlah');
        const btnMinus = document.getElementById('btnMinus');
        const btnPlus = document.getElementById('btnPlus');
        const formCheckout = document.getElementById('formCheckout');

        const stokMaksimum = Number(inputJumlah.max);

        function perbaruiTombol() {
            const jumlah = Number(inputJumlah.value);

            btnMinus.disabled = inputJumlah.disabled || jumlah <= 1;
            btnPlus.disabled = inputJumlah.disabled || jumlah >= stokMaksimum || stokMaksimum <= 0;
        }

        function ubahJumlah(perubahan) {
            if (inputJumlah.disabled || stokMaksimum <= 0) {
                return;
            }

            let jumlahSekarang = Number(inputJumlah.value);

            if (!Number.isInteger(jumlahSekarang) || jumlahSekarang < 1) {
                jumlahSekarang = 1;
            }

            let jumlahBaru = jumlahSekarang + perubahan;

            jumlahBaru = Math.max(1, Math.min(jumlahBaru, stokMaksimum));

            inputJumlah.value = jumlahBaru;

            perbaruiTombol();
        }

        btnMinus.addEventListener('click', function() {
            ubahJumlah(-1);
        });

        btnPlus.addEventListener('click', function() {
            ubahJumlah(1);
        });

        inputJumlah.addEventListener('input', function() {
            let jumlah = Number(this.value);

            if (jumlah > stokMaksimum) {
                this.value = stokMaksimum;
            }

            perbaruiTombol();
        });

        inputJumlah.addEventListener('change', function() {
            let jumlah = Number(this.value);

            if (!Number.isInteger(jumlah) || jumlah < 1) {
                this.value = 1;
            }

            if (Number(this.value) > stokMaksimum) {
                this.value = stokMaksimum;
            }

            perbaruiTombol();
        });

        formCheckout.addEventListener('submit', function(event) {
            const jumlah = Number(inputJumlah.value);

            if (
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > stokMaksimum ||
                stokMaksimum <= 0
            ) {
                event.preventDefault();

                alert('Jumlah pembelian tidak valid. Silakan periksa kembali jumlah produk.');

                inputJumlah.focus();
            }
        });

        perbaruiTombol();
    </script>

</body>

</html>
