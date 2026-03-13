<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white flex items-center justify-center min-h-screen p-6">

    <div class="bg-gray-900 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-800">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-500">PerpusDigital</h1>
            <p class="text-gray-400 mt-2">Silakan masuk ke akun kamu</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-500/20 border border-red-500 text-red-500 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="text-gray-400 text-sm block mb-2">Email</label>
                <input type="email" name="email" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:border-blue-500 outline-none transition" placeholder="email@contoh.com" required>
            </div>

            <div class="mb-6">
                <label class="text-gray-400 text-sm block mb-2">Password</label>
                <input type="password" name="password" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white focus:border-blue-500 outline-none transition" placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition shadow-lg">
                Masuk
            </button>
        </form>

        <p class="text-center text-gray-500 mt-6 text-sm">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-400 font-bold underline transition">Daftar Sekarang</a>
        </p>
    </div>

</body>
</html>