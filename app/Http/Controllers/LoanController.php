<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * Display the admin dashboard with loan information.
     *
     * @return \Illuminate\View\View
     */
    public function adminIndex()
    {
        // Get recent loans/borrowings
        $recentLoans = Borrowing::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();
        
        // Get statistics
        $totalActiveLoans = Borrowing::whereNull('return_date')->count();
        $totalOverdueLoans = Borrowing::whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();
        $totalReturnedToday = Borrowing::whereDate('return_date', Carbon::today())->count();
        
        // Book stats
        $totalBooks = Book::count();
        $availableBooks = Book::where('stock', '>', 0)->count();
        
        // User stats
        $totalUsers = User::where('is_admin', 0)->count();
        
        return view('admin.dashboard', compact(
            'recentLoans',
            'totalActiveLoans', 
            'totalOverdueLoans',
            'totalReturnedToday',
            'totalBooks',
            'availableBooks',
            'totalUsers'
        ));
    }
}