<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white flex items-center justify-center min-h-screen p-6">

    <div class="bg-gray-900 p-8 rounded-2xl shadow-2xl w-full max-w-lg border border-gray-800">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-yellow-500">Edit Data Buku</h2>
            <a href="{{ route('buku.index') }}" class="text-gray-400 hover:text-white text-sm">Batal</a>
        </div>

        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="text-gray-400 text-sm block mb-2">Judul Buku</label>
                <input type="text" name="judul" value="{{ $buku->judul }}" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-gray-400 text-sm block mb-2">Penulis</label>
                    <input type="text" name="penulis" value="{{ $buku->penulis }}" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500" required>
                </div>
                <div>
                    <label class="text-gray-400 text-sm block mb-2">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ $buku->penerbit }}" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="text-gray-400 text-sm block mb-2">Jumlah Stok</label>
                <input type="number" name="stok" value="{{ $buku->stok }}" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500" required>
            </div>

            <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-black font-bold py-3 rounded-lg transition duration-200">
                Update Data Buku
            </button>
        </form>
    </div>

</body>
</html>