<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Http\Controllers\TabunganController;
use App\Http\Controllers\ProfilController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    $user = Auth::user();

    // Ambil tabungan yang dimiliki atau di-share ke user
    $tabungans = \App\Models\Tabungan::where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhereHas('sharedUsers', function($q) use ($user) {
                      $q->where('user_id', $user->id);
                  });
        })
        ->with('transaksis')
        ->get();

    $tabunganIds = $tabungans->pluck('id');

    $totalBalance = $tabungans->sum('jumlah');

    $now = now();
    $incomeThisMonth = \App\Models\Transaksi::whereIn('tabungan_id', $tabunganIds)
        ->where('tipe', 'income')
        ->whereMonth('tanggal', $now->month)
        ->whereYear('tanggal', $now->year)
        ->sum('jumlah');

    $expenseThisMonth = \App\Models\Transaksi::whereIn('tabungan_id', $tabunganIds)
        ->where('tipe', 'expense')
        ->whereMonth('tanggal', $now->month)
        ->whereYear('tanggal', $now->year)
        ->sum('jumlah');

    // Data per tabungan untuk chart bar
    $tabunganLabels = $tabungans->pluck('nama');
    $tabunganAmounts = $tabungans->pluck('jumlah')->map(fn($v) => (float) $v);

    // Data bulanan (tahun berjalan)
    $monthly = \App\Models\Transaksi::whereIn('tabungan_id', $tabunganIds)
        ->whereYear('tanggal', $now->year)
        ->selectRaw('MONTH(tanggal) as bulan,
            SUM(CASE WHEN tipe = "income" THEN jumlah ELSE 0 END) as income,
            SUM(CASE WHEN tipe = "expense" THEN jumlah ELSE 0 END) as expense')
        ->groupBy('bulan')
        ->get()
        ->keyBy('bulan');

    $monthLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $incomeSeries = [];
    $expenseSeries = [];
    for ($m = 1; $m <= 12; $m++) {
        $incomeSeries[] = isset($monthly[$m]) ? (float) $monthly[$m]->income : 0;
        $expenseSeries[] = isset($monthly[$m]) ? (float) $monthly[$m]->expense : 0;
    }
    $tabungansCount = $tabungans->count();

    // Friendlist untuk dashboard
    $friends = $user->friends()
        ->wherePivot('status', 'accepted')
        ->orderBy('friends.updated_at', 'desc')
        ->get();

    return view('dashboard', [
        'tabungans' => $tabungans,
        'totalBalance' => $totalBalance,
        'incomeThisMonth' => $incomeThisMonth,
        'expenseThisMonth' => $expenseThisMonth,
        'tabunganLabels' => $tabunganLabels,
        'tabunganAmounts' => $tabunganAmounts,
        'monthLabels' => $monthLabels,
        'incomeSeries' => $incomeSeries,
        'expenseSeries' => $expenseSeries,
        'friends' => $friends,
        'tabungansCount' => $tabungansCount,
    ]);
})->middleware('auth')->name('dashboard');

// Simple auth views for custom login/register UI
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', function (Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $username = $request->input('username');
    $password = $request->input('password');

    // support login by email or username
    if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $credentials = ['email' => $username, 'password' => $password];
    } else {
        $credentials = ['username' => $username, 'password' => $password];
    }

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors(['username' => 'Email/Username atau password salah'])->withInput();
})->name('login.post');

Route::view('/register', 'auth.register')->name('register');
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:50|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'name' => $request->input('name'),
        'username' => $request->input('username'),
        'email' => $request->input('email'),
        'password' => Hash::make($request->input('password')),
    ]);

    // Do not auto-login: redirect user to login page with a success message
    return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login.');
})->name('register.post');

// Also expose the same UI under /admin so Filament's admin path can use custom pages
Route::view('/admin/login', 'auth.login')->name('admin.login');
Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $username = $request->input('username');
    $password = $request->input('password');

    if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $credentials = ['email' => $username, 'password' => $password];
    } else {
        $credentials = ['username' => $username, 'password' => $password];
    }

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors(['username' => 'Email/Username atau password salah'])->withInput();
})->name('admin.login.post');

Route::view('/admin/register', 'auth.register')->name('admin.register');
Route::post('/admin/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:50|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'name' => $request->input('name'),
        'username' => $request->input('username'),
        'email' => $request->input('email'),
        'password' => Hash::make($request->input('password')),
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    // Do not auto-login for admin register: ask user to login first
    return redirect()->route('admin.login')->with('status', 'Akun admin berhasil dibuat. Silakan login.');
})->name('admin.register.post');

// Tabungan Routes
Route::middleware('auth')->group(function () {
    Route::get('/tabungan', [TabunganController::class, 'index'])->name('tabungan.index');
    Route::get('/tabungan/{id}', [TabunganController::class, 'show'])->name('tabungan.show');
    Route::post('/tabungan', [TabunganController::class, 'store'])->name('tabungan.store');
    Route::put('/tabungan/{id}', [TabunganController::class, 'update'])->name('tabungan.update');
    Route::delete('/tabungan/{id}', [TabunganController::class, 'destroy'])->name('tabungan.destroy');
    Route::post('/tabungan/{id}/share', [TabunganController::class, 'share'])->name('tabungan.share');
    Route::post('/transaksi', [TabunganController::class, 'storeTransaksi'])->name('transaksi.store');
    Route::delete('/transaksi/{id}', [TabunganController::class, 'destroyTransaksi'])->name('transaksi.destroy');
});

// Profil Routes
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/friend', [ProfilController::class, 'addFriend'])->name('profil.addFriend');
    Route::post('/profil/friend/{id}/remove', [ProfilController::class, 'removeFriend'])->name('profil.removeFriend');
});

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');
