<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Akses Ditolak - POS Barokah Mart</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-sm text-center">
        <h1 class="text-2xl font-semibold mb-2">Akses Ditolak</h1>
        <p class="text-gray-600 mb-4">Anda tidak memiliki akses ke halaman ini.</p>
        <a href="{{ route('dashboard') }}" class="text-indigo-600">Kembali ke Dashboard</a>
    </div>
</body>
</html>