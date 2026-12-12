<?php

use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\WartegController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PlateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RandomizeController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureQuizDone;
use Illuminate\Support\Facades\Route;

// Kuesioner awal (onboarding)
Route::get('/kuesioner', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/kuesioner', [QuizController::class, 'store'])->name('quiz.store');
Route::get('/kuesioner/hasil', [QuizController::class, 'result'])->name('quiz.result');
Route::post('/kuesioner/lewati', [QuizController::class, 'skip'])->name('quiz.skip');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(EnsureQuizDone::class)->group(function () {

    // Randomize / Terserah Deh
    Route::get('/acak', [RandomizeController::class, 'show'])->name('random.show');
    Route::post('/acak', [RandomizeController::class, 'spin'])->name('random.spin');
    Route::post('/acak/tambah', [RandomizeController::class, 'addToPlate'])->block()->name('random.add');

    // Katalog
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/{slug}/foto', [MenuController::class, 'photo'])->name('menu.photo');
    Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

    Route::get('/warteg', fn () => view('warteg', [
        'wartegs' => \App\Models\Warteg::open()->orderBy('name')->get(),
    ]))->name('warteg.index');

    // Piring / keranjang
    Route::get('/piring', [PlateController::class, 'show'])->name('plate.show');
    Route::post('/piring/tambah/{id}', [PlateController::class, 'add'])->block()->name('plate.add');
    Route::post('/piring/kurang/{id}', [PlateController::class, 'dec'])->block()->name('plate.dec');
    Route::post('/piring/hapus/{id}', [PlateController::class, 'remove'])->block()->name('plate.remove');
    Route::get('/piring/checkout', [PlateController::class, 'checkout'])->name('plate.checkout');
    Route::get('/piring/konfirmasi', [PlateController::class, 'confirmation'])->name('plate.confirmation');
    Route::get('/piring/pilih-warteg', [PlateController::class, 'wartegPicker'])->name('plate.warteg.pick');
    Route::post('/piring/warteg', [PlateController::class, 'chooseWarteg'])->block()->name('plate.warteg');
    Route::post('/piring/pesan', [PlateController::class, 'order'])->block()->name('plate.order');
    Route::post('/piring/pesan-ulang/{index}', [PlateController::class, 'reorder'])
        ->whereNumber('index')->block()->name('plate.reorder');

    // Profil & favorit
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profil', [ProfileController::class, 'save'])->name('profile.save');
    Route::redirect('/profil/riwayat', '/pesanan');
    Route::get('/pesanan', [ProfileController::class, 'history'])->name('profile.history');
    Route::post('/favorit/{id}', [ProfileController::class, 'toggleFavorite'])->name('fav.toggle');
});

// Admin mitra warteg: lihat pesanan masuk dan ubah statusnya
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::get('/daftar', [WartegController::class, 'create'])->name('register');
    Route::post('/daftar', [WartegController::class, 'store'])->middleware('throttle:5,1')->name('register.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'orders'])->name('orders');
        Route::post('/pesanan/{order}/lanjut', [AdminController::class, 'advance'])
            ->whereNumber('order')->name('orders.advance');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

        // CRUD menu dan warteg mitra
        Route::resource('menu', FoodController::class)
            ->except('show')->parameters(['menu' => 'food'])->names('foods');
        Route::patch('/menu/{food}/stok', [FoodController::class, 'stock'])->name('foods.stock');
        Route::post('/menu/{food}/pulihkan', [FoodController::class, 'restore'])->name('foods.restore');
        Route::patch('/warteg/{warteg}/status', [WartegController::class, 'setOpeningStatus'])->name('wartegs.status');
        Route::resource('warteg', WartegController::class)
            ->only(['index', 'edit', 'update'])->parameters(['warteg' => 'warteg'])->names('wartegs');
    });
});
