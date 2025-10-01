<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // We don't need middleware here, we'll use route middleware
    }

    /**
     * Show the application home page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    
    /**
     * Show the member dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get user's borrowing statistics
        $activeBorrowings = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereNull('return_date')
            ->with('book')
            ->get();
            
        $returnedBorrowings = Borrowing::where('user_id', $user->id)
            ->whereNotNull('return_date')
            ->count();
            
        // Get overdue borrowings (only approved ones)
        $overdueBorrowings = Borrowing::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();
            
        return view('dashboard.member', compact(
            'user', 
            'activeBorrowings', 
            'returnedBorrowings', 
            'overdueBorrowings'
        ));
    }
    
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function adminDashboard()
    {
        // Get summary statistics
        $totalBooks = Book::count();
        $totalMembers = User::where('is_admin', false)->count();
        $activeBorrowings = Borrowing::whereNull('return_date')->count();
        $overdueBorrowings = Borrowing::whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();
            
        // Get recent borrowings
        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Most popular books
        $popularBooks = Book::select('books.*')
            ->leftJoin('borrowings', 'books.id', '=', 'borrowings.book_id')
            ->groupBy('books.id')
            ->selectRaw('COUNT(borrowings.id) as borrow_count')
            ->orderBy('borrow_count', 'desc')
            ->take(5)
            ->get();
            
        // Categories with book count
        $categories = Category::withCount('books')->get();
        
        return view('dashboard.admin', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'overdueBorrowings',
            'recentBorrowings',
            'popularBooks',
            'categories'
        ));
    }
    
    /**
     * Redirect to the reports controller.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reports()
    {
        return redirect()->route('admin.reports');
    }
}
