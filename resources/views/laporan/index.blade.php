<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-4 md:p-10">
    <div class="container mx-auto max-w-6xl">
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
            <div>
                <p class="text-blue-500 font-black uppercase tracking-[0.4em] text-[10px] mb-2">Data Analytics</p>
                <h1 class="text-5xl font-black tracking-tighter italic uppercase">Laporan Sirkulasi.</h1>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="bg-gray-800 hover:bg-gray-700 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all">← Dashboard</a>
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-500 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-600/20 transition-all">⎙ Cetak PDF</button>
            </div>
        </div>

        <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-800">
                        <th class="p-8">Peminjam</th>
                        <th class="p-8">Buku</th>
                        <th class="p-8">Tgl Pinjam</th>
                        <th class="p-8">Tgl Kembali</th>
                        <th class="p-8 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($laporans as $l)
                    <tr class="hover:bg-blue-500/5 transition-all">
                        <td class="p-8">
                            <p class="font-bold text-gray-200">{{ $l->user->name ?? 'User Terhapus' }}</p>
                            <p class="text-[10px] text-gray-500 font-bold uppercase">{{ $l->user->email ?? '-' }}</p>
                        </td>
                        <td class="p-8 text-blue-400 font-medium">{{ $l->buku->judul ?? 'Buku Terhapus' }}</td>
                        <td class="p-8 text-sm text-gray-400">{{ $l->tanggal_pinjam }}</td>
                        <td class="p-8 text-sm text-gray-400">{{ $l->tanggal_kembali ?? '-' }}</td>
                        <td class="p-8 text-center">
                            @if($l->status == 'dipinjam')
                                <span class="bg-yellow-500/10 text-yellow-500 px-4 py-2 rounded-full text-[10px] font-black uppercase border border-yellow-500/20">Dipinjam</span>
                            @else
                                <span class="bg-green-500/10 text-green-500 px-4 py-2 rounded-full text-[10px] font-black uppercase border border-green-500/20">Kembali</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-20 text-center text-gray-600 italic">Belum ada riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>