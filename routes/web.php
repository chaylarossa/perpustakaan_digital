<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return app(App\Http\Controllers\WelcomeController::class)->index();
})->name('home');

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

// Google OAuth routes
Route::get('/auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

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
    Route::get('/books/{book}/borrow', [App\Http\Controllers\BorrowingController::class, 'create'])->name('books.borrow');
    Route::post('/books/{book}/borrow', [App\Http\Controllers\BorrowingController::class, 'borrow'])->name('books.borrow.submit');
    Route::post('/borrowings/{borrowing}/return', [App\Http\Controllers\BorrowingController::class, 'return'])->name('borrowings.return');
    
    // Borrowing actions - penalty agreement, pickup method, delivery
    Route::post('/borrowings/{borrowing}/accept-penalty', [App\Http\Controllers\BorrowingController::class, 'acceptPenaltyAgreement'])->name('borrowings.accept-penalty');
    Route::post('/borrowings/{borrowing}/pickup-method', [App\Http\Controllers\BorrowingController::class, 'choosePickupMethod'])->name('borrowings.pickup-method');
    Route::post('/borrowings/{borrowing}/delivery-request', [App\Http\Controllers\BorrowingController::class, 'submitDeliveryRequest'])->name('borrowings.delivery-request');
    
    // Member ID Request
    Route::get('/member/request-id', [App\Http\Controllers\MemberIdRequestController::class, 'index'])->name('member.id.request');
    Route::post('/member/request-id', [App\Http\Controllers\MemberIdRequestController::class, 'store'])->name('member.id.store');
    
    // Notifications
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Books Management - accessible by both Admin and Librarian
Route::middleware(['auth', 'librarian'])->prefix('admin')->name('admin.')->group(function () {
    // Books management - use main books catalog
    Route::get('/books', function() {
        return redirect()->route('books.index');
    })->name('books.index');
    Route::get('/books/create', [App\Http\Controllers\BookController::class, 'create'])->name('books.create');
    Route::post('/books', [App\Http\Controllers\BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [App\Http\Controllers\BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [App\Http\Controllers\BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [App\Http\Controllers\BookController::class, 'destroy'])->name('books.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\LoanController::class, 'adminIndex'])->name('dashboard');
    
    // Member ID Requests
    Route::get('/member-id-requests', [App\Http\Controllers\MemberIdRequestController::class, 'adminIndex'])->name('member-id.requests');
    Route::post('/member-id/{id}/approve', [App\Http\Controllers\MemberIdRequestController::class, 'approve'])->name('member-id.approve');
    Route::post('/member-id/{id}/reject', [App\Http\Controllers\MemberIdRequestController::class, 'reject'])->name('member-id.reject');
    
    // Categories management
    Route::resource('categories', App\Http\Controllers\CategoryController::class);
    
    // Borrowings management
    Route::get('/borrowings', [App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/{borrowing}', [App\Http\Controllers\BorrowingController::class, 'show'])->name('borrowings.show');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/books', [App\Http\Controllers\ReportController::class, 'books'])->name('reports.books');
    Route::get('/reports/users', [App\Http\Controllers\ReportController::class, 'users'])->name('reports.users');
    Route::get('/reports/borrowings', [App\Http\Controllers\ReportController::class, 'borrowings'])->name('reports.borrowings');
    
    // Export Reports
    Route::get('/reports/export/books', [App\Http\Controllers\ReportController::class, 'exportBooks'])->name('reports.export.books');
    Route::get('/reports/export/users', [App\Http\Controllers\ReportController::class, 'exportUsers'])->name('reports.export.users');
    Route::get('/reports/export/borrowings', [App\Http\Controllers\ReportController::class, 'exportBorrowings'])->name('reports.export.borrowings');
    
    // User/Staff management
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
});

// Librarian routes
Route::middleware(['auth', 'librarian'])->prefix('librarian')->name('librarian.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\LibrarianController::class, 'dashboard'])->name('dashboard');
    Route::get('/borrowings', [App\Http\Controllers\LibrarianController::class, 'borrowings'])->name('borrowings');
    
    // Borrowing management
    Route::post('/borrowings/{borrowing}/approve', [App\Http\Controllers\LibrarianController::class, 'approveBorrowing'])->name('borrowings.approve');
    Route::post('/borrowings/{borrowing}/reject', [App\Http\Controllers\LibrarianController::class, 'rejectBorrowing'])->name('borrowings.reject');
    
    Route::post('/borrowings/{borrowing}/process', [App\Http\Controllers\LibrarianController::class, 'processBorrowing'])->name('borrowings.process');
    Route::post('/borrowings/{borrowing}/return', [App\Http\Controllers\LibrarianController::class, 'processReturn'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/extend', [App\Http\Controllers\LibrarianController::class, 'extendLoan'])->name('borrowings.extend');
    
    // Reports - Librarian can access same reports as admin
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/books', [App\Http\Controllers\ReportController::class, 'books'])->name('reports.books');
    Route::get('/reports/users', [App\Http\Controllers\ReportController::class, 'users'])->name('reports.users');
    Route::get('/reports/borrowings', [App\Http\Controllers\ReportController::class, 'borrowings'])->name('reports.borrowings');
    
    // Export Reports
    Route::get('/reports/export/books', [App\Http\Controllers\ReportController::class, 'exportBooks'])->name('reports.export.books');
    Route::get('/reports/export/users', [App\Http\Controllers\ReportController::class, 'exportUsers'])->name('reports.export.users');
    Route::get('/reports/export/borrowings', [App\Http\Controllers\ReportController::class, 'exportBorrowings'])->name('reports.export.borrowings');
});
