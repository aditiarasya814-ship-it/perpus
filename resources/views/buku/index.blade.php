<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b0f1a; }
        .glass-card { background: rgba(22, 27, 44, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-white p-4 md:p-10">

    <div class="container mx-auto max-w-6xl">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <p class="text-blue-500 font-black uppercase tracking-[0.4em] text-[10px] mb-2">Library Inventory</p>
                <h1 class="text-5xl font-black tracking-tighter italic uppercase">Koleksi Buku.</h1>
                <p class="text-gray-500 text-sm mt-2 max-w-md">
                    {{ Auth::user()->role == 'admin' ? 'Sistem manajemen inventaris buku perpustakaan digital.' : 'Jelajahi dan temukan literatur terbaik untuk dipinjam.' }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="bg-gray-800 hover:bg-gray-700 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all">
                    ← Dashboard
                </a>
                
                @if(Auth::user()->role == 'admin')
                <a href="{{ route('buku.create') }}" class="bg-blue-600 hover:bg-blue-500 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-600/20 transition-all">
                    + Tambah Buku
                </a>
                @endif
            </div>
        </div>

        {{-- Form Pencarian Modern --}}
        <div class="bg-[#161b2c] p-2 rounded-[2.5rem] border border-gray-800 mb-10 shadow-2xl">
            <form action="{{ route('buku.index') }}" method="GET" class="flex flex-wrap md:flex-nowrap gap-2">
                <input type="text" name="cari" value="{{ request('cari') }}" 
                       placeholder="Cari judul, penulis, atau penerbit..." 
                       class="flex-1 bg-transparent rounded-[2rem] px-8 py-4 text-sm outline-none focus:bg-gray-900 transition-all">
                
                <select name="filter_kategori" class="bg-gray-900 border border-gray-800 rounded-[2rem] px-6 py-4 text-xs font-bold uppercase tracking-wider outline-none cursor-pointer hover:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach(['Fiksi', 'Non-Fiksi', 'Pelajaran', 'Novel', 'Teknologi'] as $kat)
                        <option value="{{ $kat }}" {{ request('filter_kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="bg-blue-600 hover:bg-blue-500 px-10 py-4 rounded-[2rem] font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-600/20">
                    Cari
                </button>
            </form>
        </div>

        {{-- Table Section --}}
        <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-800">
                        <th class="p-8">Info Buku</th>
                        <th class="p-8">Kategori</th>
                        <th class="p-8 text-center">Stok</th>
                        @if(Auth::user()->role == 'admin')
                        <th class="p-8 text-center">Update Stok</th>
                        @endif
                        <th class="p-8 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($bukus as $b)
                    <tr class="hover:bg-blue-500/5 transition-all group">
                        <td class="p-8">
                            <p class="font-black text-xl text-gray-200 group-hover:text-blue-400 transition-colors">{{ $b->judul }}</p>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mt-1">{{ $b->penulis }} <span class="text-blue-900 mx-2">/</span> {{ $b->penerbit }}</p>
                        </td>
                        <td class="p-8">
                            <span class="bg-gray-900 border border-gray-700 text-gray-400 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest">
                                {{ $b->kategori }}
                            </span>
                        </td>
                        <td class="p-8 text-center">
                            <span class="text-3xl font-black {{ $b->stok > 0 ? 'text-white' : 'text-red-500' }}">
                                {{ $b->stok }}
                            </span>
                        </td>

                        @if(Auth::user()->role == 'admin')
                        <td class="p-8">
                            <form action="{{ route('buku.restok', $b->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="jumlah" min="1" value="1" 
                                       class="w-16 bg-gray-950 border border-gray-800 rounded-xl px-2 py-3 text-center text-sm font-black outline-none focus:border-green-500">
                                <button type="submit" class="bg-green-600 hover:bg-green-500 p-3 rounded-xl transition-all shadow-lg shadow-green-600/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </form>
                        </td>
                        @endif

                        <td class="p-8">
                            <div class="flex justify-center gap-3">
                                @if(Auth::user()->role == 'peminjam')
                                    @if($b->stok > 0)
                                    <a href="{{ route('peminjaman.create', ['buku_id' => $b->id]) }}" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-600/20">
                                        Pinjam
                                    </a>
                                    @else
                                    <span class="bg-gray-800 text-gray-600 px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest cursor-not-allowed italic">Habis</span>
                                    @endif
                                @else
                                    <a href="{{ route('buku.edit', $b->id) }}" class="p-4 bg-yellow-500/10 text-yellow-500 hover:bg-yellow-500 hover:text-white rounded-2xl transition-all border border-yellow-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button class="p-4 bg-red-600/10 text-red-500 hover:bg-red-600 hover:text-white rounded-2xl transition-all border border-red-600/20">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-32 text-center">
                            <div class="opacity-20 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <p class="text-gray-500 font-black uppercase tracking-widest text-xs">Data buku tidak ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <footer class="mt-12 text-center">
            <p class="text-[10px] font-black uppercase tracking-[0.5em] text