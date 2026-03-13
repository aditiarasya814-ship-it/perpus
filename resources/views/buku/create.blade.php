<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen p-6">

    <div class="container mx-auto max-w-2xl">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-blue-500">Tambah Buku Baru</h1>
                <p class="text-gray-400 mt-1">Masukkan detail koleksi buku perpustakaan</p>
            </div>
            <a href="{{ route('buku.index') }}" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl">
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Judul Buku</label>
                        <input type="text" name="judul" required
                               class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                               placeholder="Contoh: Laskar Pelangi">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Penulis</label>
                            <input type="text" name="penulis" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 outline-none transition"
                                   placeholder="Nama Penulis">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Penerbit</label>
                            <input type="text" name="penerbit" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 outline-none transition"
                                   placeholder="Nama Penerbit">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Kategori</label>
                            <select name="kategori" required
                                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 outline-none transition appearance-none cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="Fiksi">Fiksi</option>
                                <option value="Non-Fiksi">Non-Fiksi</option>
                                <option value="Pelajaran">Pelajaran</option>
                                <option value="Novel">Novel</option>
                                <option value="Teknologi">Teknologi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Jumlah Stok</label>
                            <input type="number" name="stok" required min="1"
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 outline-none transition"
                                   placeholder="0">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-blue-600/20 transform active:scale-[0.98]">
                            Simpan Koleksi Buku
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</body>
</html>