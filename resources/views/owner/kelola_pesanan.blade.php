<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | PandCraft</title>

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

        .card {
            background: #ffffff;
            border: 1px solid #e9edf2;
            border-radius: 14px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            color: #252525;
            letter-spacing: -0.4px;
        }

        .table-row:hover {
            background-color: #fffaf6;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-card {
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body class="min-h-screen text-gray-800 antialiased">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-2">
                    <span>PANDCRAFT</span>
                    <span class="text-gray-300">/</span>
                    <span class="text-orange-600">PENGELOLAAN PESANAN</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Kelola Pesanan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau pesanan pelanggan dan perkembangan transaksi PandCraft.
                </p>
            </div>

            <a href="{{ url('owner/dashboard') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                <i class="fa-solid fa-house text-orange-500"></i>
                Kembali ke Dashboard
            </a>
        </div>

        {{-- Pesanan Perlu Diproses --}}
        <section class="mb-10">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="section-title">Perlu Diproses</h2>

                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-orange-600 border border-orange-100 text-xs font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                            Menunggu
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 mt-1.5">
                        Pesanan yang masih menunggu penanganan admin.
                    </p>
                </div>

                <div class="text-xs font-semibold text-gray-500">
                    {{ $pesan_masuk->count() }} pesanan menunggu
                </div>
            </div>

            @if ($pesan_masuk->isEmpty())

                <div class="card px-6 py-14 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-orange-50 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-clipboard-check text-2xl text-orange-400"></i>
                    </div>

                    <h3 class="font-bold text-gray-800 text-base">
                        Tidak Ada Pesanan Tertunda
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Semua pesanan baru sudah tidak memiliki antrean untuk diproses.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @foreach ($pesan_masuk as $row)
                        <div class="card order-card overflow-hidden flex flex-col">

                            <div class="h-1 bg-orange-500"></div>

                            <div class="p-5 flex-1">

                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-gray-400 mb-1">
                                            INFORMASI PRODUK
                                        </p>

                                        <h3 class="font-bold text-gray-900 text-base leading-snug break-words">
                                            {{ $row->nama_produk }}
                                        </h3>
                                    </div>

                                    <span
                                        class="shrink-0 px-2.5 py-1 rounded-lg bg-orange-50 text-orange-600 text-[10px] font-extrabold uppercase tracking-wide">
                                        Baru
                                    </span>
                                </div>

                                <div class="space-y-3">

                                    <div class="flex items-center gap-3 text-sm">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-user text-gray-500 text-xs"></i>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-[10px] text-gray-400 font-semibold uppercase">
                                                Nama Pembeli
                                            </p>
                                            <p class="font-semibold text-gray-700 truncate">
                                                {{ $row->nama_pembeli }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 text-sm">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-receipt text-gray-500 text-xs"></i>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-gray-400 font-semibold uppercase">
                                                Nomor Pesanan
                                            </p>
                                            <p class="font-semibold text-gray-700">
                                                #{{ str_pad($row->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                <div class="mt-5 pt-4 border-t border-dashed border-gray-200">
                                    <p class="text-xs text-gray-400 font-medium mb-1">
                                        Total Tagihan
                                    </p>

                                    <p class="text-xl font-extrabold text-orange-600">
                                        Rp {{ number_format($row->total_harga, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>

                            <div class="px-5 pb-5">
                                <a href="{{ url('admin/detail-pesanan/' . $row->id_pesanan) }}"
                                    class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold transition shadow-sm shadow-orange-100">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                    Lihat Detail Pesanan
                                </a>
                            </div>

                        </div>
                    @endforeach

                </div>

            @endif

        </section>

        {{-- Semua Riwayat Pesanan --}}
        <section>

            <div class="mb-5">
                <h2 class="section-title">Semua Riwayat Pesanan</h2>
                <p class="text-xs text-gray-500 mt-1.5">
                    Ringkasan seluruh pesanan pelanggan yang tercatat di sistem.
                </p>
            </div>

            <div class="card overflow-hidden">

                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center">
                            <i class="fa-solid fa-list-check text-orange-500"></i>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-gray-800">
                                Riwayat Transaksi
                            </p>
                            <p class="text-[11px] text-gray-400">
                                Data pesanan PandCraft
                            </p>
                        </div>
                    </div>

                    <span class="text-xs font-semibold text-gray-500">
                        {{ $semua->count() }} data pesanan
                    </span>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left whitespace-nowrap">

                        <thead class="bg-gray-50 text-gray-500 text-[10px] uppercase tracking-wider font-bold">
                            <tr>
                                <th class="px-6 py-4 text-center">No.</th>
                                <th class="px-6 py-4">Informasi Produk</th>
                                <th class="px-6 py-4">Nama Pembeli</th>
                                <th class="px-6 py-4">Total Tagihan</th>
                                <th class="px-6 py-4 text-center">Status Pesanan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">

                            @forelse($semua as $index => $row)
                                <tr class="table-row transition-colors">

                                    <td class="px-6 py-4 text-center text-gray-400 font-semibold">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-bold text-gray-800">
                                            {{ $row->nama_produk }}
                                        </p>

                                        <p class="text-[11px] text-gray-400 mt-1">
                                            ID Pesanan:
                                            #{{ str_pad($row->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                                                <i class="fa-solid fa-user text-orange-500 text-xs"></i>
                                            </div>

                                            <span class="font-medium text-gray-700">
                                                {{ $row->nama_pembeli }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-bold text-gray-800">
                                            Rp {{ number_format($row->total_harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        @php
                                            $status = $row->status_pesanan;

                                            $c = [
                                                'Menunggu' => [
                                                    'bg' => 'bg-orange-50 border-orange-100',
                                                    'text' => 'text-orange-600',
                                                    'icon' => 'fa-clock',
                                                ],
                                                'Dikirim' => [
                                                    'bg' => 'bg-blue-50 border-blue-100',
                                                    'text' => 'text-blue-600',
                                                    'icon' => 'fa-truck-fast',
                                                ],
                                                'Selesai' => [
                                                    'bg' => 'bg-green-50 border-green-100',
                                                    'text' => 'text-green-600',
                                                    'icon' => 'fa-circle-check',
                                                ],
                                            ][$status] ?? [
                                                'bg' => 'bg-gray-50 border-gray-200',
                                                'text' => 'text-gray-500',
                                                'icon' => 'fa-circle-question',
                                            ];
                                        @endphp

                                        <span class="status-badge border {{ $c['bg'] }} {{ $c['text'] }}">
                                            <i class="fa-solid {{ $c['icon'] }}"></i>
                                            {{ $status }}
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div
                                            class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-inbox text-gray-400 text-xl"></i>
                                        </div>

                                        <p class="font-bold text-gray-700">
                                            Belum Ada Riwayat Pesanan
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Data pesanan akan muncul di bagian ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                    <p class="text-[11px] text-gray-400">
                        Data ditampilkan berdasarkan catatan pesanan yang tersimpan.
                    </p>
                </div>

            </div>

        </section>

        {{-- Footer --}}
        <div class="text-center mt-8">
            <p class="text-[11px] text-gray-400">
                PandCraft Management System
            </p>
        </div>

    </div>

</body>

</html>
