<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

// Public routes
Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('home');

// Debug route
Route::get('/debug-welcome', function () {
    $controller = new App\Http\Controllers\WelcomeController();
    $data = $controller->index()->getData();
    return response()->json($data);
});

// Redirect /home to /dashboard
Route::get('/home', function () {
    return redirect('/dashboard');
});

Auth::routes();

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});

// Book cover placeholder
Route::get('/book-placeholder/{id}', [App\Http\Controllers\BookImageController::class, 'placeholder'])->name('book.placeholder');

// Member routes
Route::middleware(['auth'])->group(function () {
    Route::get('/books', [App\Http\Controllers\BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [App\Http\Controllers\BookController::class, 'show'])->name('books.show');
    Route::get('/borrowings', [App\Http\Controllers\BorrowingController::class, 'userBorrowings'])->name('user.borrowings');
    Route::post('/books/{book}/borrow', [App\Http\Controllers\BorrowingController::class, 'borrow'])->name('books.borrow');
    Route::post('/borrowings/{borrowing}/return', [App\Http\Controllers\BorrowingController::class, 'return'])->name('borrowings.return');
    
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\LoanController::class, 'adminIndex'])->name('dashboard');
    
    // Books management
    Route::get('/books', [App\Http\Controllers\BookController::class, 'adminIndex'])->name('books.index');
    Route::get('/books/create', [App\Http\Controllers\BookController::class, 'create'])->name('books.create');
    Route::post('/books', [App\Http\Controllers\BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [App\Http\Controllers\BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [App\Http\Controllers\BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [App\Http\Controllers\BookController::class, 'destroy'])->name('books.destroy');
    
    // Categories management
    Route::resource('categories', App\Http\Controllers\CategoryController::class);
    
    // Borrowings management
    Route::get('/borrowings', [App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/{borrowing}', [App\Http\Controllers\BorrowingController::class, 'show'])->name('borrowings.show');
    Route::post('/borrowings/{borrowing}/approve', [App\Http\Controllers\BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{borrowing}/reject', [App\Http\Controllers\BorrowingController::class, 'reject'])->name('borrowings.reject');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/books', [App\Http\Controllers\ReportController::class, 'books'])->name('reports.books');
    Route::get('/reports/users', [App\Http\Controllers\ReportController::class, 'users'])->name('reports.users');
    Route::get('/reports/borrowings', [App\Http\Controllers\ReportController::class, 'borrowings'])->name('reports.borrowings');
});
