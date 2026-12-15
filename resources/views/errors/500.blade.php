<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Kesalahan Server | PandCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F7F5EF;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-6">

    <main class="w-full max-w-lg bg-white rounded-2xl shadow-sm p-10 text-center">

        <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center" style="background:#FFF3E3;">
            <span class="text-3xl font-bold" style="color:#E99A3C;">!</span>
        </div>

        <p class="text-sm font-semibold tracking-widest mb-3" style="color:#E99A3C;">
            ERROR 500
        </p>

        <h1 class="text-3xl font-bold mb-3" style="color:#1B4332;">
            Terjadi Kesalahan Server
        </h1>

        <p class="text-gray-600 leading-relaxed mb-8">
            Maaf, terjadi gangguan pada sistem kami.
            Silakan coba kembali beberapa saat lagi.
            Jika masalah berlanjut, hubungi administrator.
        </p>

        <a href="{{ url('/') }}"
            class="inline-block px-7 py-3 rounded-lg text-white font-semibold transition hover:opacity-90"
            style="background:#2E7D32;">
            Kembali ke Beranda
        </a>

        <p class="text-xs text-gray-400 mt-8">PandCraft</p>

    </main>

</body>

</html>
