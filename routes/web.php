<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KrsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $settings = DB::table('portal_settings')->first();
    $articles = DB::table('articles')->where('published', true)->latest('tanggal_publikasi')->get();
    $prodi = DB::table('study_programs')->get();
    return view('portal.index', compact('settings', 'articles', 'prodi'));
})->name('portal.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard');
    Route::get('/dashboard/perpustakaan-digital', function () {
        $items = DB::table('library_items')->latest()->get();
        return view('dashboard.library', compact('items'));
    })->name('library.index');
    Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
    Route::patch('/krs-items/{item}/nilai', [KrsController::class, 'inputNilai'])->name('krs.nilai');
});
