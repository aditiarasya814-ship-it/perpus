<?php

use Illuminate\Support\Facades\Route;
use App\Models\{Buku, Peminjaman, User};
use App\Http\Controllers\{BukuController, PeminjamanController, LaporanController};
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// 1. AKSES DEPAN (Tetap Sama)
Route::get('/', fn() => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));

// 2. AUTH SYSTEM (Ditambah sedikit pengamanan session)
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', function (Request $request) {
    $creds = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($creds)) {
        $request->session()->regenerate(); // Tambahan: keamanan session
        return redirect()->intended('dashboard');
    }
    return back()->withErrors(['email' => 'Gagal login! Periksa kembali email dan password.']);
});

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required', 
        'email' => 'required|email|unique:users', 
        'password' => 'required|confirmed'
    ]);
    $user = User::create([...$data, 'password' => bcrypt($request->password), 'role' => 'peminjam']);
    Auth::login($user);
    return redirect()->route('dashboard');
});

Route::post('/logout', function (Request $request) {
    Auth::logout(); 
    $request->session()->invalidate(); 
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// 3. AREA LOGIN (Wajib Login)
Route::middleware('auth')->group(function () {
    
    // DASHBOARD LOGIC (Tetap sesuai aslinya)
    Route::get('/dashboard', function () {
        $data = [
            'totalBuku' => Buku::count(),
            'totalPinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'totalUser' => User::count()
        ];

        if (Auth::user()->role == 'admin') {
            return view('admin_dashboard', $data);
        }
        return view('dashboard', $data);
    })->name('dashboard');

    // ROUTES FITUR
    // Pindahkan rute spesifik (restok) ke atas resource agar tidak dianggap sebagai ID
    Route::patch('/buku/{id}/restok', [BukuController::class, 'restok'])->name('buku.restok');
    
    Route::resource('buku', BukuController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    
    Route::get('/my-peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.user');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});