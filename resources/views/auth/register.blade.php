<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white flex items-center justify-center min-h-screen p-6">
    <div class="bg-gray-900 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-800">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-500 text-center">Daftar Akun</h1>
        </div>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="text-gray-400 text-sm block mb-2">Nama Lengkap</label>
                <input type="text" name="name" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white outline-none" required>
            </div>
            <div class="mb-4">
                <label class="text-gray-400 text-sm block mb-2">Email</label>
                <input type="email" name="email" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white outline-none" required>
            </div>
            <div class="mb-4">
                <label class="text-gray-400 text-sm block mb-2">Password</label>
                <input type="password" name="password" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white outline-none" required>
            </div>
            <div class="mb-6">
                <label class="text-gray-400 text-sm block mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white outline-none" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg">Daftar</button>
        </form>
    </div>
</body>
</html>