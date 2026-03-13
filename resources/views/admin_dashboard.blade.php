<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Center - Admin Perpus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-6 font-sans antialiased">

    <div class="container mx-auto max-w-6xl">
        {{-- Header Admin --}}
        <div class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-blue-600 rounded-full shadow-[0_0_15px_rgba(37,99,235,0.5)]"></div>
                <h1 class="text-2xl font-black text-white italic tracking-tighter">PerpusDigital<span class="text-blue-500">.sys</span></h1>
            </div>
            
            <div class="flex items-center gap-4 bg-[#161b2c]/60 p-2 pr-5 rounded-2xl border border-gray-800 backdrop-blur-md shadow-2xl">
                <div class="w-10 h-10 bg-gradient-to-tr from-blue-700 to-blue-400 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-blue-600/20 uppercase">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-xs font-black text-gray-100 uppercase tracking-tight">{{ Auth::user()->name }}</p>
                    <p class="text-[9px] text-blue-400 uppercase font-black tracking-[0.2em]">Root Administrator</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="ml-4">
                    @csrf
                    <button class="bg-red-500/5 text-red-500 hover:bg-red-500 hover:text-white text-[9px] font-black px-4 py-2 rounded-xl transition-all border border-red-500/10 uppercase tracking-widest">
                        Exit
                    </button>
                </form>
            </div>
        </div>

        {{-- Panel Utama Admin --}}
        <div class="bg-[#161b2c] rounded-[3.5rem] p-10 md:p-16 border border-gray-800 shadow-[0_0_50px_rgba(0,0,0,0.5)] relative overflow-hidden">
            {{-- Decorative Light Leak --}}
            <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-blue-600/5 blur-[120px] rounded-full"></div>
            <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] bg-purple-600/5 blur-[120px] rounded-full"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-4">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                    </span>
                    <p class="text-blue-500 font-black uppercase tracking-[0.5em] text-[10px]">Secure Environment Active</p>
                </div>
                <h2 class="text-7xl md:text-8xl font-black mb-16 tracking-tighter italic text-white leading-none">Control<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-200 to-gray-600">Center.</span></h2>

                {{-- Dashboard Stats --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="group bg-gray-950/50 border border-gray-800 p-10 rounded-[3rem] hover:border-blue-500/50 transition-all duration-500">
                        <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-6">Database Index</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-8xl font-black text-white font-mono leading-none tracking-tighter">{{ $totalBuku }}</h3>
                            <span class="text-blue-500 font-black text-[10px] uppercase italic mb-2 tracking-widest">Books</span>
                        </div>
                    </div>

                    <div class="group bg-gray-950/50 border border-gray-800 p-10 rounded-[3rem] hover:border-green-500/50 transition-all duration-500">
                        <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-6">Active Loans</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-8xl font-black text-green-500 font-mono leading-none tracking-tighter">{{ $totalPinjam }}</h3>
                            <span class="text-green-500 font-black text-[10px] uppercase italic mb-2 tracking-widest">Active</span>
                        </div>
                    </div>

                    <div class="group bg-gray-950/50 border border-gray-800 p-10 rounded-[3rem] hover:border-purple-500/50 transition-all duration-500">
                        <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-6">User Records</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-8xl font-black text-purple-500 font-mono leading-none tracking-tighter">{{ $totalUser }}</h3>
                            <span class="text-purple-500 font-black text-[10px] uppercase italic mb-2 tracking-widest">Users</span>
                        </div>
                    </div>
                </div>

                {{-- Action Interface --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16">
                    <a href="{{ route('buku.index') }}" class="group bg-blue-600 hover:bg-blue-500 p-8 rounded-[2.2rem] transition-all shadow-2xl shadow-blue-600/20 text-center border-b-8 border-blue-800 active:border-b-0 active:translate-y-2">
                        <p class="font-black text-xs uppercase tracking-widest italic group-hover:scale-110 transition-transform">📂 Katalog</p>
                    </a>
                    
                    <a href="{{ route('peminjaman.index') }}" class="group bg-green-600 hover:bg-green-500 p-8 rounded-[2.2rem] transition-all shadow-2xl shadow-green-600/20 text-center border-b-8 border-green-800 active:border-b-0 active:translate-y-2">
                        <p class="font-black text-xs uppercase tracking-widest italic group-hover:scale-110 transition-transform">🔄 Sirkulasi</p>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="group bg-gray-800 hover:bg-gray-700 p-8 rounded-[2.2rem] transition-all text-center border border-gray-700 border-b-8 border-black active:border-b-0 active:translate-y-2">
                        <p class="font-black text-xs uppercase tracking-widest italic group-hover:scale-110 transition-transform text-gray-400">📊 Laporan</p>
                    </a>

                    <a href="{{ route('buku.create') }}" class="group bg-purple-600 hover:bg-purple-500 p-8 rounded-[2.2rem] transition-all shadow-2xl shadow-purple-600/20 text-center border-b-8 border-purple-800 active:border-b-0 active:translate-y-2">
                        <p class="font-black text-xs uppercase tracking-widest italic group-hover:scale-110 transition-transform text-white">✨ Insert New</p>
                    </a>
                </div>
            </div>
        </div>

        <footer class="mt-16 text-center">
            <p class="text-[10px] font-black uppercase tracking-[1em] text-gray-800">
                Verified Access • <span class="text-blue-900">Rasya Aditya</span> • System 2.0
            </p>
        </footer>
    </div>

</body>
</html>