<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Show the reports dashboard.
     */
    public function index()
    {
        // Get summary statistics
        $statistics = [
            'total_books' => Book::count(),
            'total_users' => User::where('is_admin', false)->count(),
            'total_borrowings' => Borrowing::count(),
            'active_borrowings' => Borrowing::whereNull('return_date')->count(),
        ];

        // Most borrowed books (top 5)
        $mostBorrowedBooks = Book::select('books.*', DB::raw('COUNT(borrowings.id) as borrow_count'))
            ->leftJoin('borrowings', 'books.id', '=', 'borrowings.book_id')
            ->groupBy('books.id')
            ->orderBy('borrow_count', 'DESC')
            ->limit(5)
            ->get();

        // Most active users (top 5)
        $mostActiveUsers = User::select('users.*', DB::raw('COUNT(borrowings.id) as borrow_count'))
            ->leftJoin('borrowings', 'users.id', '=', 'borrowings.user_id')
            ->where('users.is_admin', false)
            ->groupBy('users.id')
            ->orderBy('borrow_count', 'DESC')
            ->limit(5)
            ->get();

        // Books by category
        $booksByCategory = Category::select('categories.name', DB::raw('COUNT(books.id) as book_count'))
            ->leftJoin('books', 'categories.id', '=', 'books.category_id')
            ->groupBy('categories.id')
            ->orderBy('book_count', 'DESC')
            ->get();

        // Recent borrowings (last 10)
        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();

        // Books with zero stock
        $outOfStockBooks = Book::where('stock', 0)->count();

        return view('admin.reports.index', compact(
            'statistics',
            'mostBorrowedBooks',
            'mostActiveUsers',
            'booksByCategory',
            'recentBorrowings',
            'outOfStockBooks'
        ));
    }

    /**
     * Generate a detailed book report.
     */
    public function books()
    {
        $books = Book::with('category')
            ->withCount(['borrowings as total_borrowed'])
            ->withCount(['borrowings as active_borrowings' => function ($query) {
                $query->whereNull('return_date');
            }])
            ->get();

        return view('admin.reports.books', compact('books'));
    }

    /**
     * Generate a detailed user activity report.
     */
    public function users()
    {
        $users = User::where('is_admin', false)
            ->withCount(['borrowings as total_borrowed'])
            ->withCount(['borrowings as active_borrowings' => function ($query) {
                $query->whereNull('return_date');
            }])
            ->get();

        return view('admin.reports.users', compact('users'));
    }

    /**
     * Generate a detailed borrowing history report.
     */
    public function borrowings(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Apply filters if provided
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->whereNull('return_date');
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('return_date');
            }
        }

        if ($request->has('from_date')) {
            $query->whereDate('borrow_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('borrow_date', '<=', $request->to_date);
        }

        $borrowings = $query->orderBy('borrow_date', 'DESC')->paginate(20);

        return view('admin.reports.borrowings', compact('borrowings'));
    }
}
