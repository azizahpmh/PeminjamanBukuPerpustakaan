<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;

Route::get('/', [AuthController::class, 'redirectToLogin'])->name('root');

Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ===== REGISTER DIPISAH USER & ADMIN =====
Route::get('/register', [AuthController::class, 'redirectToUserRegister'])->name('register');

Route::get('/register/user', [AuthController::class, 'showUserRegisterForm'])
    ->name('register.user');
Route::post('/register/user', [AuthController::class, 'registerUser']);

Route::get('/register/admin', [AuthController::class, 'showAdminRegisterForm'])
    ->name('register.admin');
Route::post('/register/admin', [AuthController::class, 'registerAdmin']);
// ========================================

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // update profil & password untuk semua yang login
    Route::put('/profile', [HomeController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [HomeController::class, 'updatePassword'])->name('profile.password');

    // BOOKS - bisa diakses user & admin
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/search', [BookController::class, 'search'])->name('books.search');

    // =================== USER ===================
    Route::middleware('role:user')->group(function () {
        Route::get('/profile', [HomeController::class, 'profile'])->name('user.profile');

        // Cart
        Route::post('/cart/add/{book}', [CartController::class, 'add'])->name('cart.add');
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

        // Loans
        Route::post('/loans/submit', [LoanController::class, 'submitFromCart'])->name('loans.submit');
        Route::get('/loans', [LoanController::class, 'userLoans'])->name('loans.user');
        Route::post('/loans/{loan}/extend', [LoanController::class, 'extend'])->name('loans.extend');

        // Reviews
        Route::post('/books/{book}/review', [ReviewController::class, 'store'])->name('reviews.store');
    });

    // =================== ADMIN ==================
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/admin/profile', [HomeController::class, 'profile'])->name('admin.profile');

        // Kelola Buku
        Route::get('/admin/books', [BookController::class, 'adminIndex'])->name('admin.books.index');
        Route::get('/admin/books/create', [BookController::class, 'create'])->name('admin.books.create');
        Route::post('/admin/books', [BookController::class, 'store'])->name('admin.books.store');
        Route::get('/admin/books/{book}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
        Route::put('/admin/books/{book}', [BookController::class, 'update'])->name('admin.books.update');
        Route::delete('/admin/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');

        // Kelola Peminjaman
        Route::get('/admin/loans', [LoanController::class, 'adminIndex'])->name('admin.loans.index');
        Route::post('/admin/loans/{loan}/status', [LoanController::class, 'updateStatus'])->name('admin.loans.status');
    });
});
