<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SembakoBerkah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white max-w-md w-full rounded-2xl shadow-lg border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-sky-700">SembakoBerkah</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk ke Panel Inventaris UMKM</p>
        </div>

        @if(session('error'))
            <div class="bg-rose-100 border border-rose-300 text-rose-700 px-4 py-2.5 rounded-lg mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" value="admin@sembako.com" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" value="password" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
            </div>
            <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-2.5 rounded-lg font-medium text-sm transition">
                Masuk Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('katalog') }}" class="text-xs text-slate-500 hover:text-sky-600">&larr; Kembali ke Halaman Promosi Toko</a>
        </div>
    </div>

</body>
</html>