<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - PandCraft</title>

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

        .product-image {
            transition: transform .35s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col text-gray-800 antialiased">

    @php
        $searchValue = request()->query('search', '');

        if (!is_string($searchValue)) {
            $searchValue = '';
        }
    @endphp

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 sm:h-20 flex items-center justify-between gap-4">

                <!-- LOGO -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center">
                        <i class="fa-solid fa-leaf text-white text-lg"></i>
                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-serif font-bold text-brand-dark tracking-tight">
                            PandCraft<span class="text-accent">.</span>
                        </h1>
                        <p class="text-[9px] sm:text-[10px] tracking-[0.16em] text-gray-400 font-semibold">
                            HANDMADE WITH CARE
                        </p>
                    </div>
                </a>

                <!-- NAVIGATION -->
                <div class="flex items-center gap-2 sm:gap-3">

                    <a href="{{ url('lihat_pesanan') }}"
                        class="inline-flex items-center gap-2 px-3 sm:px-4 py-2.5 rounded-lg text-sm font-semibold text-brand-dark border border-gray-200 hover:bg-brand-light hover:border-green-200 transition">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="hidden sm:inline">Pesanan Saya</span>
                    </a>

                    <form action="{{ url('/logoutpembeli') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="inline-flex items-center gap-2 px-3 sm:px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-dark hover:bg-brand transition">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        <!-- HEADING & SEARCH -->
        <section class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">

                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-8 h-[2px] bg-accent"></span>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
                            Koleksi PandCraft
                        </p>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-serif font-bold text-brand-dark leading-tight">
                        Eksplorasi Produk
                    </h2>

                    <p class="text-sm text-gray-500 mt-3 max-w-xl leading-relaxed">
                        Temukan berbagai kerajinan tangan berbahan daun pandan yang dibuat dengan kreativitas dan
                        ketelitian.
                    </p>
                </div>

                <!-- SEARCH -->
                <div class="w-full lg:w-80 shrink-0">
                    <form action="{{ url('/pembeli/katalog') }}" method="GET" class="relative">

                        <input type="text" name="search" id="search" value="{{ $searchValue }}" maxlength="100"
                            autocomplete="off" placeholder="Cari produk..." aria-label="Cari produk"
                            class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand shadow-sm transition">

                        <button type="submit" aria-label="Cari"
                            class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand transition">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>

                    </form>

                    @error('search')
                        <p class="mt-2 text-xs text-red-600" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>
        </section>

        <!-- PRODUCT SECTION -->
        <section>

            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-brand-dark">
                        Semua Produk
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Pilih produk favorit Anda.
                    </p>
                </div>

                <span
                    class="inline-flex items-center gap-2 text-xs font-semibold text-brand-dark bg-brand-light px-3 py-2 rounded-lg">
                    <i class="fa-solid fa-leaf"></i>
                    Handmade
                </span>
            </div>

            <!-- PRODUCT GRID -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5">

                @forelse($data as $row)
                    @php
                        $stokProduk = max(0, (int) ($row->stok ?? 0));
                        $produkTersedia = $stokProduk > 0 && ($row->status_produk ?? '') === 'Tersedia';
                        $gambarProduk = is_string($row->gambar ?? null) ? trim($row->gambar) : '';
                        $namaProduk = is_string($row->nama_produk ?? null) ? $row->nama_produk : 'Produk';
                    @endphp

                    <article
                        class="product-card group bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col hover:border-green-200 hover:shadow-lg hover:shadow-green-900/5 transition-all duration-300">

                        <!-- IMAGE -->
                        <div
                            class="relative aspect-square bg-[#F9F8F3] overflow-hidden flex items-center justify-center p-4">

                            @if (!$produkTersedia)
                                <div
                                    class="absolute inset-0 z-10 bg-white/65 backdrop-blur-[2px] flex items-center justify-center">
                                    <span
                                        class="bg-gray-800 text-white text-[10px] sm:text-xs font-bold tracking-wider px-4 py-2 rounded-full">
                                        STOK HABIS
                                    </span>
                                </div>
                            @endif

                            @if ($gambarProduk !== '')
                                <img src="{{ rtrim(config('filesystems.disks.s3.url'), '/') . '/gambar_produk/' . basename($gambarProduk) }}"
                                    alt="{{ $namaProduk }}" loading="lazy"
                                    class="product-image w-full h-full object-contain"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden flex-col items-center justify-center text-gray-400">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <span class="text-[10px]">Foto tidak tersedia</span>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fa-regular fa-image text-3xl mb-2"></i>
                                    <span class="text-[10px]">Foto tidak tersedia</span>
                                </div>
                            @endif

                            @if ($produkTersedia)
                                <span
                                    class="absolute top-3 left-3 bg-white border border-green-100 text-brand text-[9px] font-bold px-2.5 py-1 rounded-md">
                                    TERSEDIA
                                </span>
                            @endif

                        </div>

                        <!-- PRODUCT DETAILS -->
                        <div class="p-3 sm:p-4 flex flex-col flex-1">

                            <h4
                                class="text-sm font-semibold text-gray-800 leading-snug line-clamp-2 min-h-10 group-hover:text-brand transition-colors">
                                {{ $namaProduk }}
                            </h4>

                            <div class="mt-3">
                                <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-1">
                                    Harga
                                </p>

                                <p class="text-base sm:text-lg font-bold text-brand-dark">
                                    Rp {{ number_format((float) ($row->harga ?? 0), 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-gray-500">
                                    <i class="fa-solid fa-cubes-stacked mr-1 text-gray-400"></i>
                                    Stok
                                </span>

                                <span
                                    class="text-xs font-semibold {{ $produkTersedia ? 'text-gray-700' : 'text-red-600' }}">
                                    {{ $stokProduk }} unit
                                </span>
                            </div>

                            <!-- BUY BUTTON -->
                            <div class="mt-4">
                                @if ($produkTersedia)
                                    <a href="{{ url('detail_produk/' . $row->id_produk) }}"
                                        class="w-full flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white font-semibold text-xs sm:text-sm py-2.5 px-3 rounded-lg transition duration-200">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        Lihat Produk
                                    </a>
                                @else
                                    <button type="button" disabled
                                        class="w-full flex items-center justify-center gap-2 bg-gray-100 border border-gray-200 text-gray-400 font-semibold text-xs sm:text-sm py-2.5 px-3 rounded-lg cursor-not-allowed">
                                        <i class="fa-solid fa-ban"></i>
                                        Tidak Tersedia
                                    </button>
                                @endif
                            </div>

                        </div>
                    </article>

                @empty

                    <!-- EMPTY STATE -->
                    <div class="col-span-full bg-white border border-gray-200 rounded-xl py-16 px-5 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-light flex items-center justify-center mb-5">
                            <i class="fa-solid fa-box-open text-2xl text-brand"></i>
                        </div>

                        <h3 class="text-lg font-bold text-brand-dark">
                            Produk Tidak Ditemukan
                        </h3>

                        <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                            Produk yang Anda cari belum tersedia. Coba gunakan kata kunci lain.
                        </p>

                        @if ($searchValue !== '')
                            <a href="{{ url('/pembeli/katalog') }}"
                                class="inline-flex items-center justify-center mt-5 px-5 py-2.5 bg-brand hover:bg-brand-dark text-white text-sm font-semibold rounded-lg transition">
                                Tampilkan Semua Produk
                            </a>
                        @endif

                    </div>
                @endforelse

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">

            <div class="flex items-center gap-2">
                <i class="fa-solid fa-leaf text-brand"></i>
                <span class="text-sm font-bold text-brand-dark">PandCraft</span>
            </div>

            <p class="text-xs text-gray-400 text-center">
                © {{ date('Y') }} PandCraft. Hak Cipta Dilindungi.
            </p>

            <p class="text-xs text-gray-400">
                Kerajinan Tangan Daun Pandan
            </p>

        </div>
    </footer>

</body>

</html>
