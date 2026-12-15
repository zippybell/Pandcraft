<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penjualan | PandCraft</title>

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

        .history-card {
            background: #ffffff;
            border: 1px solid #e9edf2;
            border-radius: 14px;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .history-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="min-h-screen text-gray-800 antialiased">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 lg:py-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-2">
                    <span>PANDCRAFT</span>
                    <span class="text-gray-300">/</span>
                    <span class="text-orange-600">RIWAYAT PENJUALAN</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Riwayat Penjualan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau catatan transaksi dan pendapatan dari penjualan PandCraft.
                </p>
            </div>

            <a href="{{ url('/owner/dashboard') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                <i class="fa-solid fa-house text-orange-500"></i>
                Kembali ke Dashboard
            </a>

        </div>

        {{-- Ringkasan --}}
        <div class="bg-white border border-gray-200 rounded-xl px-5 py-4 mb-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-receipt text-orange-500"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-gray-800">
                        Catatan Transaksi
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Seluruh riwayat penjualan yang tercatat
                    </p>
                </div>
            </div>

            <span class="text-sm font-extrabold text-orange-600">
                {{ $data->count() }} transaksi
            </span>
        </div>

        {{-- Daftar Riwayat --}}
        <div class="space-y-4">

            @forelse ($data as $row)
                <div class="history-card overflow-hidden">

                    {{-- Informasi Pembeli dan Tanggal --}}
                    <div
                        class="px-5 sm:px-6 py-4 bg-gray-50 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user text-orange-500 text-sm"></i>
                            </div>

                            <div>
                                <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">
                                    Pembeli
                                </p>
                                <p class="text-sm font-bold text-gray-800 mt-0.5">
                                    {{ $row->nama_pembeli }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-xs font-semibold text-gray-500">
                            <i class="fa-regular fa-calendar text-orange-500"></i>

                            @if (!empty($row->tgl_pesanan))
                                {{ \Carbon\Carbon::parse($row->tgl_pesanan)->format('d-m-Y') }}
                            @else
                                -
                            @endif
                        </div>

                    </div>

                    {{-- Informasi Produk dan Pendapatan --}}
                    <div class="p-5 sm:px-6 sm:py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                        {{-- Produk --}}
                        <div class="flex items-center gap-4 flex-1 min-w-0">

                            <div
                                class="w-16 h-16 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-box-open text-orange-500 text-2xl"></i>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400 mb-1">
                                    Produk Terjual
                                </p>

                                <h3 class="font-extrabold text-gray-900 text-base sm:text-lg leading-snug break-words">
                                    {{ $row->nama_produk }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Jumlah:
                                    <span class="font-bold text-gray-700">
                                        {{ $row->jumlah }} pcs
                                    </span>
                                </p>
                            </div>

                        </div>

                        {{-- Pendapatan --}}
                        <div class="md:text-right md:border-l md:border-gray-100 md:pl-7">

                            <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400 mb-1">
                                Total Pendapatan
                            </p>

                            <p class="text-xl font-extrabold text-orange-600">
                                Rp {{ number_format((float) $row->total_harga, 0, ',', '.') }}
                            </p>

                            <div class="mt-2">
                                @if ($row->status_pembayaran === 'Pembayaran Berhasil')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-600 border border-green-100 text-[11px] font-bold">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Pembayaran Berhasil
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-orange-600 border border-orange-100 text-[11px] font-bold">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ $row->status_pembayaran ?? 'Belum ada informasi pembayaran' }}
                                    </span>
                                @endif
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="bg-white border border-gray-200 rounded-xl px-6 py-14 text-center">

                    <div class="w-16 h-16 rounded-2xl bg-orange-50 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-receipt text-2xl text-orange-400"></i>
                    </div>

                    <h3 class="text-base font-extrabold text-gray-800">
                        Belum Ada Riwayat Penjualan
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Riwayat transaksi akan ditampilkan setelah terdapat penjualan.
                    </p>

                </div>
            @endforelse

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
