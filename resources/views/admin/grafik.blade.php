<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Penjualan | PandCraft</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .content-card {
            background: #ffffff;
            border: 1px solid #e9edf2;
            border-radius: 14px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 430px;
        }

        @media (max-width: 640px) {
            .chart-container {
                height: 390px;
            }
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
                    <span class="text-orange-600">STATISTIK PENJUALAN</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Statistik Penjualan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau produk dengan jumlah penjualan tertinggi.
                </p>
            </div>

            <a href="{{ url('/admin/dashboard') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                <i class="fa-solid fa-house text-orange-500"></i>
                Kembali ke Dashboard
            </a>

        </div>

        {{-- Statistik Grafik --}}
        <div class="content-card overflow-hidden">

            {{-- Card Header --}}
            <div
                class="px-5 sm:px-7 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-chart-bar text-orange-500 text-lg"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-extrabold text-gray-900">
                            Top 10 Produk Terlaris
                        </h2>

                        <p class="text-xs text-gray-400 mt-1">
                            Peringkat produk berdasarkan total item yang terjual.
                        </p>
                    </div>
                </div>

                <span
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-orange-50 border border-orange-100 text-xs font-semibold text-orange-600">
                    <i class="fa-solid fa-chart-line"></i>
                    10 Produk Teratas
                </span>

            </div>

            {{-- Chart --}}
            <div class="p-5 sm:p-7">

                @if ($data->isEmpty())
                    <div class="py-20 text-center">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                            <i class="fa-solid fa-chart-column text-2xl text-gray-300"></i>
                        </div>

                        <h3 class="text-sm font-bold text-gray-700">
                            Belum Ada Data Penjualan
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Grafik akan ditampilkan setelah terdapat transaksi penjualan.
                        </p>
                    </div>
                @else
                    <div class="chart-container">
                        <canvas id="grafikProduk"></canvas>
                    </div>
                @endif

                <div
                    class="mt-5 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                    <p class="text-xs text-gray-400">
                        <i class="fa-solid fa-circle-info text-orange-400 mr-1"></i>
                        Data diurutkan berdasarkan jumlah item yang terjual.
                    </p>

                    <p class="text-xs font-semibold text-gray-500">
                        Satuan: Item
                    </p>

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="text-center mt-8">
            <p class="text-[11px] text-gray-400">
                PandCraft Management System
            </p>
        </div>

    </div>

    @if ($data->isNotEmpty())
        <script>
            const labelsProduk = @json($data->pluck('nama_produk')->values());
            const jumlahTerjual = @json($data->pluck('total_terjual')->values());

            const ctx = document.getElementById('grafikProduk').getContext('2d');

            new Chart(ctx, {
                type: 'bar',

                data: {
                    labels: labelsProduk,

                    datasets: [{
                        label: 'Jumlah Terjual',
                        data: jumlahTerjual,

                        backgroundColor: '#F97316',
                        hoverBackgroundColor: '#EA580C',

                        borderRadius: 6,
                        borderSkipped: false,

                        barThickness: 'flex',
                        maxBarThickness: 30
                    }]
                },

                options: {
                    indexAxis: 'y',

                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'nearest'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#252525',
                            titleColor: '#FFFFFF',
                            bodyColor: '#F3F4F6',

                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false,

                            titleFont: {
                                family: 'Plus Jakarta Sans',
                                size: 12,
                                weight: '700'
                            },

                            bodyFont: {
                                family: 'Plus Jakarta Sans',
                                size: 12
                            },

                            callbacks: {
                                label: function(context) {
                                    return 'Jumlah terjual: ' + context.parsed.x + ' item';
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0,
                                color: '#9CA3AF',

                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 11
                                },

                                padding: 10
                            },

                            grid: {
                                color: '#F1F2F4',
                                drawTicks: false
                            },

                            border: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Jumlah Item Terjual',
                                color: '#9CA3AF',

                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 11,
                                    weight: '600'
                                }
                            }
                        },

                        y: {
                            ticks: {
                                color: '#6B7280',

                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 11,
                                    weight: '600'
                                },

                                padding: 10
                            },

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            }
                        }
                    }
                }
            });
        </script>
    @endif

</body>

</html>
