<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | PandCraft</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f7f8fa;
        }

        .detail-card {
            background: #ffffff;
            border: 1px solid #e9edf2;
            border-radius: 14px;
        }

        .info-label {
            font-size: 10px;
            font-weight: 800;
            color: #9ca3af;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }
    </style>
</head>

<body class="min-h-screen text-gray-800 antialiased">

    <div class="max-w-3xl mx-auto px-4 py-8 sm:py-10">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-3">
            <span>PANDCRAFT</span>
            <span class="text-gray-300">/</span>
            <span>KELOLA PESANAN</span>
            <span class="text-gray-300">/</span>
            <span class="text-orange-600">DETAIL PESANAN</span>
        </div>

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                    Detail Pesanan
                </h1>
                <p class="text-sm text-gray-500 mt-1.5">
                    Informasi lengkap transaksi pelanggan PandCraft.
                </p>
            </div>

            <span
                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-orange-50 text-orange-600 border border-orange-100 text-xs font-bold">
                <i class="fa-solid fa-receipt"></i>
                Pesanan #{{ str_pad($data->id_pesanan, 4, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        {{-- Informasi Produk --}}
        <div class="detail-card overflow-hidden mb-5">

            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-extrabold text-gray-800">
                    Informasi Produk
                </h2>
            </div>

            <div class="p-5">
                <div class="flex flex-col sm:flex-row gap-5">

                    <div
                        class="w-full sm:w-32 h-32 rounded-xl bg-gray-50 border border-gray-100 overflow-hidden shrink-0">
                        <img src="{{ rtrim(config('filesystems.disks.s3.url'), '/') . '/gambar_produk/' . basename($data->gambar) }}"
                            alt="{{ $data->nama_produk }}"
                            class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-center">
                        <p class="text-[10px] uppercase tracking-wider font-extrabold text-gray-400 mb-2">
                            Nama Produk
                        </p>

                        <h3 class="text-lg font-extrabold text-gray-900 leading-snug break-words">
                            {{ $data->nama_produk }}
                        </h3>

                        <div class="flex flex-wrap gap-x-6 gap-y-3 mt-4">

                            <div>
                                <p class="info-label">Jumlah Pesanan</p>
                                <p class="info-value">
                                    {{ $data->jumlah }} unit
                                </p>
                            </div>

                            <div>
                                <p class="info-label">Total Tagihan</p>
                                <p class="text-lg font-extrabold text-orange-600">
                                    Rp {{ number_format($data->total_harga, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Informasi Pembeli --}}
        <div class="detail-card overflow-hidden mb-5">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-user text-orange-500"></i>
                </div>

                <div>
                    <h2 class="text-sm font-extrabold text-gray-800">
                        Informasi Pembeli
                    </h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">
                        Data pelanggan yang melakukan pemesanan
                    </p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <p class="info-label">Nama Pembeli</p>
                    <p class="info-value">
                        {{ $data->nama_pembeli }}
                    </p>
                </div>

                <div>
                    <p class="info-label">Nomor Telepon</p>
                    <p class="info-value">
                        {{ $data->no_hp }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="info-label">Alamat Pengiriman</p>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-location-dot text-orange-500 mt-1 text-xs"></i>
                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ $data->alamat }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Status Pesanan dan Pembayaran --}}
        <div class="detail-card overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-extrabold text-gray-800">
                    Status Transaksi
                </h2>
                <p class="text-[11px] text-gray-400 mt-1">
                    Informasi perkembangan pesanan dan pembayaran.
                </p>
            </div>

            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Status Pesanan --}}
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fa-solid fa-box text-orange-500 text-sm"></i>
                        <p class="info-label mb-0">Status Pesanan</p>
                    </div>

                    @php
                        $statusPesanan = $data->status_pesanan;

                        $statusPesananStyle =
                            [
                                'Menunggu' => 'bg-orange-50 text-orange-600 border-orange-100',
                                'Dikirim' => 'bg-blue-50 text-blue-600 border-blue-100',
                                'Selesai' => 'bg-green-50 text-green-600 border-green-100',
                            ][$statusPesanan] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                    @endphp

                    <span
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-xs font-bold {{ $statusPesananStyle }}">
                        {{ $statusPesanan }}
                    </span>
                </div>

                {{-- Status Pembayaran --}}
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fa-solid fa-wallet text-orange-500 text-sm"></i>
                        <p class="info-label mb-0">Informasi Pembayaran</p>
                    </div>

                    <p class="text-sm font-bold text-gray-800">
                        {{ $data->metode_bayar ?? '-' }}
                    </p>

                    @php
                        $statusPembayaran = $data->status_pembayaran ?? 'Belum Bayar';

                        $statusPembayaranStyle =
                            [
                                'Belum Bayar' => 'text-orange-600',
                                'Menunggu Pembayaran' => 'text-yellow-600',
                                'Pembayaran Berhasil' => 'text-green-600',
                            ][$statusPembayaran] ?? 'text-gray-500';
                    @endphp

                    <p class="text-xs font-bold mt-2 {{ $statusPembayaranStyle }}">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        {{ $statusPembayaran }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Tombol Kembali --}}
        <div class="flex justify-start mt-6">
            <a href="{{ url('/owner/pesanan') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white border border-gray-200 text-gray-600 text-sm font-bold hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Kelola Pesanan
            </a>
        </div>

        {{-- Footer --}}
        <div class="text-center mt-8">
            <p class="text-[11px] text-gray-400">
                PandCraft Management System
            </p>
        </div>

    </div>

</body>

</html>
