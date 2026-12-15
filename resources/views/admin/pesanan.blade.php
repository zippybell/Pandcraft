<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | PandCraft Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f7f7f7;
            color: #333333;
        }

        .card-shadow {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.25em 1.25em;
            padding-right: 2rem;
        }

        .custom-select:disabled {
            cursor: not-allowed;
            opacity: 1;
        }

        .custom-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(238, 77, 45, 0.12);
        }
    </style>
</head>

<body class="min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-extrabold text-gray-800">
                    PandCraft<span class="text-orange-600">.</span>
                </h1>

                <span class="hidden sm:inline-block text-xs font-semibold text-gray-400 border-l border-gray-200 pl-3">
                    ADMIN PANEL
                </span>
            </div>

            <a href="{{ url('/admin/dashboard') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-orange-600 transition-colors">
                <i class="fa-solid fa-house text-xs"></i>
                Dashboard
            </a>

        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-7">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-semibold text-orange-600 uppercase tracking-wider">
                    PandCraft
                </span>
                <span class="text-gray-300">/</span>
                <span class="text-xs text-gray-500">
                    Manajemen Toko
                </span>
            </div>

            <h2 class="text-2xl font-bold text-gray-800">
                Kelola Pesanan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Pantau pesanan pelanggan dan perbarui status pesanan serta pembayarannya.
            </p>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="mb-5 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                <i class="fa-solid fa-circle-check text-green-600 mt-0.5"></i>
                <p class="text-sm font-medium text-green-700">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                <i class="fa-solid fa-circle-exclamation text-red-600 mt-0.5"></i>
                <p class="text-sm font-medium text-red-700">
                    {{ session('error') }}
                </p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <p class="text-sm font-semibold text-red-700">
                        Terdapat kesalahan input.
                    </p>
                </div>

                <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Informasi Status -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-5 card-shadow">
            <div class="flex flex-col gap-4">

                <div>
                    <p class="text-xs font-bold text-gray-700 mb-2">
                        Status Pesanan
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="text-xs text-gray-600">Menunggu</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                            <span class="text-xs text-gray-600">Dikirim</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                            <span class="text-xs text-gray-600">Selesai</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-3">
                    <p class="text-xs font-bold text-gray-700 mb-2">
                        Status Pembayaran
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="text-xs text-gray-600">Belum Bayar / Menunggu Pembayaran</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                            <span class="text-xs text-gray-600">Pembayaran Berhasil</span>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-gray-400">
                    Status pembayaran yang sudah berhasil tidak dapat diubah kembali.
                </p>

            </div>
        </div>

        <!-- Tabel Pesanan -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden card-shadow">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-800">
                        Daftar Pesanan
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Informasi pesanan dan pembayaran pelanggan.
                    </p>
                </div>

                <span class="text-xs font-semibold text-gray-500">
                    {{ $data->count() }} pesanan
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs uppercase tracking-wide">
                            <th class="px-5 py-4 text-center font-semibold">No.</th>
                            <th class="px-5 py-4 font-semibold">Produk</th>
                            <th class="px-5 py-4 font-semibold">Pembeli</th>
                            <th class="px-5 py-4 font-semibold">Total Harga</th>
                            <th class="px-5 py-4 font-semibold">Metode</th>
                            <th class="px-5 py-4 text-center font-semibold">Status Pesanan</th>
                            <th class="px-5 py-4 text-center font-semibold">Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($data as $no => $row)

                            @php
                                if ($row->metode_bayar === 'COD') {
                                    $statusPembayaranTersedia = ['Belum Bayar', 'Pembayaran Berhasil'];
                                    $statusPembayaranAwal = 'Belum Bayar';
                                } elseif ($row->metode_bayar === 'Transfer') {
                                    $statusPembayaranTersedia = ['Menunggu Pembayaran', 'Pembayaran Berhasil'];
                                    $statusPembayaranAwal = 'Menunggu Pembayaran';
                                } else {
                                    $statusPembayaranTersedia = [];
                                    $statusPembayaranAwal = null;
                                }

                                $pembayaranBerhasil = $row->status_pembayaran === 'Pembayaran Berhasil';

                                $statusPembayaranValid = in_array(
                                    $row->status_pembayaran,
                                    $statusPembayaranTersedia,
                                    true,
                                );

                                $pembayaranTerkunci =
                                    $pembayaranBerhasil || !$statusPembayaranValid || empty($statusPembayaranTersedia);
                            @endphp

                            <tr class="hover:bg-orange-50/30 transition-colors">

                                <!-- Nomor -->
                                <td class="px-5 py-4 text-center text-gray-400 font-medium">
                                    {{ $no + 1 }}
                                </td>

                                <!-- Produk -->
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $row->nama_produk }}
                                    </p>
                                </td>

                                <!-- Pembeli -->
                                <td class="px-5 py-4">
                                    <span class="font-medium text-gray-700">
                                        {{ $row->nama_pembeli }}
                                    </span>
                                </td>

                                <!-- Total -->
                                <td class="px-5 py-4">
                                    <span class="font-bold text-gray-800 whitespace-nowrap">
                                        Rp{{ number_format($row->total_harga, 0, ',', '.') }}
                                    </span>
                                </td>

                                <!-- Metode -->
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-600 text-xs font-semibold">
                                        {{ $row->metode_bayar ?? 'Tidak tersedia' }}
                                    </span>
                                </td>

                                <!-- Status Pesanan -->
                                <td class="px-5 py-4 text-center">

                                    <form action="{{ url('/admin/pesanan/update-status') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="id" value="{{ $row->id_pesanan }}">

                                        <select name="status" onchange="this.form.submit()"
                                            class="custom-select w-full min-w-[135px] max-w-[165px] cursor-pointer border rounded-lg px-3 py-2 text-xs font-semibold
                                            {{ $row->status_pesanan === 'Menunggu'
                                                ? 'bg-yellow-50 text-yellow-700 border-yellow-200'
                                                : ($row->status_pesanan === 'Dikirim'
                                                    ? 'bg-blue-50 text-blue-700 border-blue-200'
                                                    : 'bg-green-50 text-green-700 border-green-200') }}">

                                            <option value="Menunggu"
                                                {{ $row->status_pesanan === 'Menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>

                                            <option value="Dikirim"
                                                {{ $row->status_pesanan === 'Dikirim' ? 'selected' : '' }}>
                                                Dikirim
                                            </option>

                                            <option value="Selesai"
                                                {{ $row->status_pesanan === 'Selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>

                                        </select>
                                    </form>

                                </td>

                                <!-- Status Pembayaran -->
                                <td class="px-5 py-4 text-center">

                                    <form action="{{ url('/admin/pesanan/update-pembayaran') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="id" value="{{ $row->id_pesanan }}">

                                        <select name="status_pembayaran" onchange="this.form.submit()"
                                            @disabled($pembayaranTerkunci)
                                            class="custom-select w-full min-w-[190px] max-w-[210px] border rounded-lg px-3 py-2 text-xs font-semibold
                                            {{ $pembayaranBerhasil
                                                ? 'bg-green-50 text-green-700 border-green-200'
                                                : 'bg-yellow-50 text-yellow-700 border-yellow-200' }}
                                            {{ $pembayaranTerkunci ? 'opacity-100' : 'cursor-pointer hover:border-orange-400' }}">

                                            @if ($row->status_pembayaran && !$statusPembayaranValid)
                                                <option value="{{ $row->status_pembayaran }}" selected>
                                                    {{ $row->status_pembayaran }}
                                                </option>
                                            @endif

                                            @foreach ($statusPembayaranTersedia as $status)
                                                <option value="{{ $status }}"
                                                    {{ $row->status_pembayaran === $status ? 'selected' : '' }}>
                                                    {{ $status }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @if ($pembayaranBerhasil)
                                            <p class="text-xs text-green-600 mt-1.5">
                                                Status terkunci
                                            </p>
                                        @elseif (!$statusPembayaranValid)
                                            <p class="text-xs text-red-500 mt-1.5">
                                                Status tidak valid
                                            </p>
                                        @endif

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-receipt text-3xl text-gray-300 mb-3"></i>

                                        <p class="text-sm font-semibold text-gray-600">
                                            Belum ada data pesanan
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Data pesanan pelanggan akan ditampilkan di halaman ini.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            PandCraft Management System
        </p>

    </main>

</body>

</html>
