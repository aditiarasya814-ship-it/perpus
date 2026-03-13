<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirkulasi - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b0f1a; }
        .glass-card { background: rgba(22, 27, 44, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-white p-4 md:p-10">

    <div class="container mx-auto max-w-6xl">
        {{-- HEADER DINAMIS --}}
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <p class="{{ Auth::user()->role == 'admin' ? 'text-green-500' : 'text-blue-500' }} font-black uppercase tracking-[0.4em] text-[10px] mb-2">
                    {{ Auth::user()->role == 'admin' ? 'Administrator Access' : 'Personal Records' }}
                </p>
                <h1 class="text-5xl font-black tracking-tighter italic uppercase">
                    {{ Auth::user()->role == 'admin' ? 'Sirkulasi.' : 'Pinjaman Saya.' }}
                </h1>
                <p class="text-gray-500 text-sm mt-2 max-w-md italic">
                    {{ Auth::user()->role == 'admin' ? 'Sistem kontrol dan validasi pengembalian literatur perpustakaan.' : 'Pantau tenggat waktu dan status buku yang sedang Anda pelajari.' }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="bg-gray-800 hover:bg-gray-700 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all">
                    ← Dashboard
                </a>
                @if(Auth::user()->role == 'peminjam')
                <a href="{{ route('buku.index') }}" class="bg-blue-600 hover:bg-blue-500 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-600/20">
                    + Pinjam Buku
                </a>
                @endif
            </div>
        </div>

        {{-- TABEL DATA PREMIUM --}}
        <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-800">
                        @if(Auth::user()->role == 'admin')
                        <th class="p-8">Account Info</th>
                        @endif
                        <th class="p-8">Resource Details</th>
                        <th class="p-8 text-center">Timeline</th>
                        <th class="p-8 text-center">Current Status</th>
                        @if(Auth::user()->role == 'admin')
                        <th class="p-8 text-center">Control Panel</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($peminjamans as $p)
                    <tr class="hover:bg-blue-500/5 transition-all group">
                        
                        {{-- Kolom Nama (Hanya Admin) --}}
                        @if(Auth::user()->role == 'admin')
                        <td class="p-8">
                            <p class="font-black text-lg text-gray-200">{{ $p->user->name }}</p>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">{{ $p->user->email }}</p>
                        </td>
                        @endif

                        <td class="p-8">
                            <p class="text-blue-400 font-black italic group-hover:scale-105 transition-transform origin-left">{{ $p->buku->judul }}</p>
                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-1">{{ $p->buku->kategori }}</p>
                        </td>
                        
                        <td class="p-8 text-center">
                            <div class="inline-flex flex-col items-center">
                                <span class="text-[10px] font-black text-gray-600 uppercase mb-1">Duration</span>
                                <div class="flex items-center gap-2 bg-gray-950 px-3 py-2 rounded-xl border border-gray-800">
                                    <span class="text-[10px] font-mono text-blue-500">{{ $p->tanggal_pinjam }}</span>
                                    <span class="text-gray-700">/</span>
                                    <span class="text-[10px] font-mono text-red-500">{{ $p->tanggal_kembali ?? '∞' }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="p-8 text-center">
                            <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-sm
                                {{ $p->status == 'dipinjam' 
                                    ? 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20' 
                                    : 'bg-green-500/10 text-green-500 border border-green-500/20' }}">
                                {{ $p->status }}
                            </span>
                        </td>

                        {{-- Tombol Aksi (Hanya Admin) --}}
                        @if(Auth::user()->role == 'admin')
                        <td class="p-8">
                            <div class="flex justify-center">
                                @if($p->status == 'dipinjam')
                                <form action="{{ route('peminjaman.update', $p->id) }}" method="POST" onsubmit="return confirm('Sistem: Konfirmasi pemulihan stok buku?')">
                                    @csrf @method('PUT')
                                    <button class="px-6 py-3 bg-green-600 hover:bg-green-500 text-white rounded-xl transition-all text-[10px] font-black uppercase tracking-widest shadow-lg shadow-green-600/20 active:scale-95">
                                        Receive Book
                                    </button>
                                </form>
                                @else
                                <div class="flex items-center gap-2 text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="font-black text-[10px] uppercase tracking-widest italic">Archived</span>
                                </div>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role == 'admin' ? '5' : '3' }}" class="p-32 text-center">
                            <div class="opacity-10 mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-gray-600 font-black uppercase tracking-[0.3em] text-xs">No Circulation Data Found</h3>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="mt-12 text-center">
            <p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-700">
                &copy; 2026 PerpusDigital • Circulation Sub-System by <span class="text-blue-900 italic">Rasya Aditya</span>
            </p>
        </footer>
    </div>

</body>
</html>