<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - PandCraft</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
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
                            light: '#E8F5E9',
                            DEFAULT: '#2E7D32',
                            dark: '#1B4332',
                        },
                        accent: {
                            DEFAULT: '#E99A3C',
                            light: '#FFF3E3',
                            dark: '#C77920',
                        },
                        cream: '#F7F5EF',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #F7F5EF;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col text-gray-800 antialiased">

    @php
        $statusPesanan = is_string($pesanan->status_pesanan ?? null) ? $pesanan->status_pesanan : 'Tidak diketahui';

        $statusPembayaran = is_string($pesanan->status_pembayaran ?? null)
            ? $pesanan->status_pembayaran
            : 'Belum tersedia';

        $metodeBayar = is_string($pesanan->metode_bayar ?? null) ? $pesanan->metode_bayar : '-';

        $gambarProduk = is_string($pesanan->gambar ?? null) ? trim($pesanan->gambar) : '';

        $namaProduk = is_string($pesanan->nama_produk ?? null) ? $pesanan->nama_produk : 'Produk';

        $jumlahProduk = max(0, (int) ($pesanan->jumlah ?? 0));
        $totalHarga = (float) ($pesanan->total_harga ?? 0);

        $statusPesananClass = match ($statusPesanan) {
            'Menunggu' => 'bg-accent-light text-accent-dark border-orange-200',
            'Dikirim' => 'bg-brand-light text-brand-dark border-green-200',
            'Selesai' => 'bg-brand text-white border-brand',
            default => 'bg-gray-100 text-gray-600 border-gray-200',
        };

        $statusPembayaranClass = match ($statusPembayaran) {
            'Pembayaran Berhasil' => 'bg-brand-light text-brand-dark border-green-200',
            'Menunggu Pembayaran' => 'bg-accent-light text-accent-dark border-orange-200',
            'Belum Bayar' => 'bg-red-50 text-red-700 border-red-200',
            default => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    @endphp

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-4 flex items-center justify-between gap-4">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center">
                    <i class="fa-solid fa-leaf text-white text-lg"></i>
                </div>

                <div>
                    <h1 class="text-xl font-serif font-bold text-brand-dark tracking-tight">
                        PandCraft<span class="text-accent">.</span>
                    </h1>
                    <p class="text-[10px] text-gray-400 tracking-wider font-semibold">
                        HANDMADE WITH CARE
                    </p>
                </div>
            </a>

            <a href="{{ url('lihat_pesanan') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-brand-dark hover:text-brand transition">
                <i class="fa-solid fa-receipt"></i>
                <span class="hidden sm:inline">Pesanan Saya</span>
            </a>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 max-w-5xl mx-auto w-full px-5 sm:px-8 py-8 sm:py-10">

        <!-- PAGE HEADING -->
        <section class="mb-7">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-accent"></span>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-brand">
                    Informasi Pesanan
                </p>
            </div>

            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-brand-dark">
                Detail Pesanan
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Lihat informasi produk dan perkembangan pesanan Anda.
            </p>
        </section>

        <!-- ORDER STATUS -->
        <section class="bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 shadow-sm mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                <div>
                    <p class="text-sm text-gray-500 mb-3">Status Pesanan</p>

                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-sm font-bold {{ $statusPesananClass }}">
                        <i class="fa-solid fa-circle-check text-xs"></i>
                        {{ $statusPesanan }}
                    </span>
                </div>

                <div class="sm:text-right border-t sm:border-t-0 sm:border-l border-gray-100 pt-4 sm:pt-0 sm:pl-7">
                    <p class="text-sm text-gray-500 mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-extrabold text-brand-dark">
                        Rp {{ number_format($totalHarga, 0, ',', '.') }}
                    </p>
                </div>

            </div>
        </section>

        <!-- INFORMATION GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            <!-- PRODUCT INFORMATION -->
            <section class="lg:col-span-3 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-5 sm:px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-brand-light flex items-center justify-center">
                            <i class="fa-solid fa-box-open text-brand"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-brand-dark text-base">
                                Informasi Produk
                            </h3>
                            <p class="text-xs text-gray-400 mt-1">
                                Produk yang Anda pesan
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-6">

                    <div class="flex flex-col sm:flex-row gap-5">

                        <!-- PRODUCT IMAGE -->
                        <div
                            class="w-full sm:w-40 h-40 shrink-0 bg-cream rounded-xl overflow-hidden flex items-center justify-center border border-gray-100">

                            @if ($gambarProduk !== '')
                                <img src="{{ rtrim(config('filesystems.disks.s3.url'), '/') . '/gambar_produk/' . basename($gambarProduk) }}"
                                    alt="{{ $namaProduk }}" class="w-full h-full object-contain p-2"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">

                                <div class="hidden flex-col items-center justify-center text-gray-400 p-4">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <p class="text-xs font-medium">Gambar tidak tersedia</p>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center text-gray-400 p-4">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <p class="text-xs font-medium">Gambar tidak tersedia</p>
                                </div>
                            @endif

                        </div>

                        <!-- PRODUCT DETAILS -->
                        <div class="flex-1 flex flex-col justify-center">

                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">
                                Nama Produk
                            </p>

                            <h4 class="text-lg font-bold text-brand-dark leading-snug">
                                {{ $namaProduk }}
                            </h4>

                            <div class="mt-5 pt-4 border-t border-gray-100">
                                <p class="text-sm text-gray-500 mb-1">
                                    Jumlah Pesanan
                                </p>

                                <p class="text-base font-bold text-gray-800">
                                    {{ $jumlahProduk }} item
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- TOTAL -->
                    <div class="mt-6 pt-5 border-t border-gray-100">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm font-medium text-gray-500">
                                Total Harga Pesanan
                            </span>

                            <span class="text-lg font-extrabold text-brand">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                </div>
            </section>

            <!-- PAYMENT INFORMATION -->
            <section class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-5 sm:px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-accent-light flex items-center justify-center">
                            <i class="fa-solid fa-wallet text-accent-dark"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-brand-dark text-base">
                                Informasi Pembayaran
                            </h3>
                            <p class="text-xs text-gray-400 mt-1">
                                Metode dan status pembayaran
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-5">

                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-2">
                            METODE PEMBAYARAN
                        </p>

                        <p class="font-bold text-brand-dark flex items-center gap-2">
                            @if ($metodeBayar === 'COD')
                                <i class="fa-solid fa-truck text-brand"></i>
                            @elseif ($metodeBayar === 'Transfer')
                                <i class="fa-solid fa-building-columns text-brand"></i>
                            @endif

                            {{ $metodeBayar }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-2">
                            STATUS PEMBAYARAN
                        </p>

                        <span
                            class="inline-flex items-center px-3 py-2 rounded-full border text-xs font-bold {{ $statusPembayaranClass }}">
                            {{ $statusPembayaran }}
                        </span>
                    </div>

                    <div class="border-t border-gray-100 pt-5">

                        @if ($metodeBayar === 'COD')
                            <div class="rounded-xl bg-accent-light border border-orange-100 p-4">
                                <div class="flex items-center gap-2 text-accent-dark mb-2">
                                    <i class="fa-solid fa-hand-holding-dollar"></i>
                                    <p class="font-bold text-sm">Cash on Delivery</p>
                                </div>

                                <p class="text-sm text-orange-900/80 leading-relaxed">
                                    Pembayaran dilakukan secara langsung kepada kurir saat pesanan diterima.
                                </p>
                            </div>
                        @elseif ($metodeBayar === 'Transfer')
                            <div class="rounded-xl bg-brand-light border border-green-100 p-4">

                                <div class="flex items-center gap-2 text-brand-dark mb-3">
                                    <i class="fa-solid fa-building-columns"></i>
                                    <p class="font-bold text-sm">Pembayaran Transfer</p>
                                </div>

                                <p class="text-sm text-gray-600 mb-3">
                                    Silakan transfer ke rekening berikut:
                                </p>

                                <div class="bg-white rounded-lg p-3 border border-green-100">
                                    <p class="text-xs text-gray-500">Bank BNI</p>

                                    <p class="text-lg font-extrabold tracking-wider text-brand-dark mt-1">
                                        1234567890
                                    </p>

                                    <p class="text-sm text-gray-600 mt-1">
                                        a.n. PandCraft
                                    </p>
                                </div>

                                <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                                    Pastikan nominal transfer sesuai dengan total pembayaran pesanan Anda.
                                </p>

                            </div>
                        @else
                            <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                                <p class="text-sm text-gray-600">
                                    Informasi metode pembayaran belum tersedia.
                                </p>
                            </div>
                        @endif

                    </div>
                </div>
            </section>

        </div>

        <!-- NAVIGATION -->
        <div class="mt-8 flex flex-col-reverse sm:flex-row justify-between gap-3">

            <a href="{{ url('lihat_pesanan') }}"
                class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 hover:border-gray-300 transition">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Pesanan Saya
            </a>

            <a href="{{ url('pembeli/katalog') }}"
                class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-brand text-white font-semibold text-sm hover:bg-brand-dark transition shadow-sm">
                Lanjut Belanja
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

        <!-- FOOTER -->
        <footer class="text-center mt-12 pb-4">
            <p class="text-xs text-gray-400">
                © {{ date('Y') }} PandCraft. Hak Cipta Dilindungi.
            </p>
        </footer>

    </main>

</body>

</html>
