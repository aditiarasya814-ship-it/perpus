<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen p-6">

    <div class="container mx-auto max-w-2xl">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-green-500">Pinjam Buku</h1>
                <p class="text-gray-400 mt-1">Silakan pilih buku yang ingin dipinjam</p>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Pilih Buku</label>
                        <select name="buku_id" required
                                class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-green-500 outline-none transition appearance-none cursor-pointer">
                            <option value="" disabled selected>-- Pilih Buku Tersedia --</option>
                            @foreach($bukus as $b)
                                <option value="{{ $b->id }}">{{ $b->judul }} (Stok: {{ $b->stok }})</option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-500 mt-2 italic">*Hanya buku dengan stok lebih dari 0 yang muncul</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required
                               class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-green-500 outline-none transition">
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-green-600/20 transform active:scale-[0.98]">
                            Konfirmasi Peminjaman
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</body>
</html>