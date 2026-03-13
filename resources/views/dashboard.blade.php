<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-6 font-sans">

    @if(Auth::user()->role == 'admin')
        <div class="container mx-auto max-w-6xl">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-black text-blue-500 italic">PerpusDigital.zip</h1>
                <div class="flex items-center gap-4 bg-gray-900/80 p-2 pr-4 rounded-2xl border border-gray-800 shadow-xl">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center font-bold">R</div>
                    <div class="text-left leading-tight">
                        <p class="text-sm font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-blue-400 font-black tracking-widest uppercase">ADMINISTRATOR</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#161b2c] rounded-[3rem] p-12 border border-gray-800 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/10 blur-[120px]"></div>
                <div class="relative z-10 text-center md:text-left">
                    <p class="text-blue-500 font-black uppercase tracking-[0.4em] text-xs mb-3">Administrator Mode</p>
                    <h2 class="text-6xl font-black mb-12 tracking-tighter">Control Center.</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                        <div class="bg-gray-950/40 border border-gray-800 p-8 rounded-[2.5rem]">
                            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest mb-4">Database Buku</p>
                            <h3 class="text-7xl font-black text-white font-mono">{{ $totalBuku }}</h3>
                        </div>
                        <div class="bg-gray-950/40 border border-gray-800 p-8 rounded-[2.5rem]">
                            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest mb-4">Siswa Meminjam</p>
                            <h3 class="text-7xl font-black text-green-500 font-mono">{{ $totalPinjam }}</h3>
                        </div>
                        <div class="bg-gray-950/40 border border-gray-800 p-8 rounded-[2.5rem]">
                            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest mb-4">Total Anggota</p>
                            <h3 class="text-7xl font-black text-purple-500 font-mono">{{ $totalUser }}</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('buku.index') }}" class="bg-blue-600 hover:bg-blue-500 p-5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">📂 Data Buku</a>
                        <a href="{{ route('peminjaman.index') }}" class="bg-green-600 hover:bg-green-500 p-5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">🔄 Sirkulasi</a>
                        <a href="{{ route('laporan.index') }}" class="bg-gray-800 hover:bg-gray-700 p-5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all border border-gray-700">📊 Laporan</a>
                        <a href="{{ route('buku.create') }}" class="bg-purple-600 hover:bg-purple-500 p-5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">✨ Tambah Baru</a>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="container mx-auto max-w-5xl">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-black text-blue-500 italic">PerpusDigital</h1>
                <div class="flex items-center gap-4">
                    <p class="text-sm font-bold">{{ Auth::user()->name }} <span class="block text-[10px] text-gray-500 text-right uppercase">PEMINJAM</span></p>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-xl text-xs font-bold transition">Keluar</button></form>
                </div>
            </div>

            <div class="bg-[#161b2c] rounded-[2.5rem] p-10 border border-gray-800 shadow-2xl">
                <h2 class="text-4xl font-black mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-gray-400 mb-10 italic">Kamu masuk sebagai: <span class="text-blue-500 font-bold uppercase">PEMINJAM</span></p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-gray-950/30 border border-gray-800 p-8 rounded-2xl">
                        <p class="text-gray-500 text-[10px] font-bold tracking-widest mb-2">TOTAL KOLEKSI BUKU</p>
                        <p class="text-5xl font-black text-blue-500 font-mono">{{ $totalBuku }}</p>
                    </div>
                    <div class="bg-gray-950/30 border border-gray-800 p-8 rounded-2xl">
                        <p class="text-gray-500 text-[10px] font-bold tracking-widest mb-2 text-green-500/50">PEMINJAMAN AKTIF</p>
                        <p class="text-5xl font-black text-green-500 font-mono">{{ $totalPinjam }}</p>
                    </div>
                    <div class="bg-gray-950/30 border border-gray-800 p-8 rounded-2xl">
                        <p class="text-gray-500 text-[10px] font-bold tracking-widest mb-2 text-purple-500/50">TOTAL ANGGOTA</p>
                        <p class="text-5xl font-black text-purple-500 font-mono">{{ $totalUser }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('peminjaman.user') }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-500 py-4 rounded-xl font-bold transition shadow-lg shadow-blue-600/20">📖 Riwayat Pinjam Saya</a>
                    <a href="{{ route('buku.index') }}" class="flex-1 text-center bg-gray-800 hover:bg-gray-700 py-4 rounded-xl font-bold transition border border-gray-700">📚 Lihat Daftar Buku</a>
                </div>
            </div>
        </div>
    @endif

    <footer class="mt-12 text-center text-gray-700 text-[10px] font-black uppercase tracking-[0.5em]">
        &copy; 2026 PERPUSDIGITAL &bull; <span class="text-gray-600 italic">RASYA ADITYA</span>
    </footer>

</body>
</html>