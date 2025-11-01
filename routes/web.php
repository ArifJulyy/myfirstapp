<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
=======
use App\Http\Controllers\Login;
>>>>>>> 4c9f756 (initial project)

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
<<<<<<< HEAD
| Semua route utama untuk login, dashboard, dan logout
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::middleware('auth')->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
=======
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Route untuk login
Route::get('/', [Login::class, 'showLoginForm'])->name('login');
Route::post('/', [Login::class, 'login'])->name('login.process');

// Route untuk logout
Route::get('/logout', [Login::class, 'logout'])->name('logout');

// Route untuk dashboard (setelah login)
Route::get('/dashboard', function () {
    // Cek apakah user sudah login
    if (!session()->has('user_id')) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
    }

    return view('dashboard', [
        'username' => session('username'),
        'jwt_token' => session('jwt_token'),
        'user_id' => session('user_id')
    ]);
})->name('dashboard');
>>>>>>> 4c9f756 (initial project)
