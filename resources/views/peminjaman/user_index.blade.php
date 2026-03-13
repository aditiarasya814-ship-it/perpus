<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjam - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-blue-500">Pinjaman Saya</h1>
            <a href="{{ route('dashboard') }}" class="bg-gray-800 px-4 py-2 rounded-lg hover:bg-gray-700">Dashboard</a>
        </div>
        <div class="grid gap-4">
            @forelse($peminjamans as $p)
            <div class="bg-gray-900 border border-gray-800 p-5 rounded-2xl flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-lg text-blue-400">{{ $p->buku->judul }}</h4>
                    <p class="text-gray-500 text-sm italic">Dipinjam pada: {{ $p->tanggal_pinjam }}</p>
                </div>
                <span class="px-4 py-1 rounded-full text-xs font-bold {{ $p->status == 'dipinjam' ? 'bg-yellow-500/10 text-yellow-500' : 'bg-green-500/10 text-green-500' }}">
                    {{ strtoupper($p->status) }}
                </span>
            </div>
            @empty
            <div class="text-center py-20 text-gray-500 italic">Belum ada riwayat pinjam.</div>
            @endforelse
        </div>
        <footer class="mt-8 text-center text-gray-600 text-sm">
            © 2026 PerpusDigital • Created with ❤️ by <span class="font-bold">Rasya Aditya</span>
        </footer>
    </div>
</body>
</html>