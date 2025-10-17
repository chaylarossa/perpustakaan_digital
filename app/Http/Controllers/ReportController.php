<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user || (!$user->is_admin && $user->role !== 'librarian')) {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });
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

        // Monthly borrowing statistics (January - December current year)
        $monthlyBorrowings = [];
        $currentYear = now()->year;
        for ($month = 1; $month <= 12; $month++) {
            $monthlyBorrowings[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'month_num' => $month,
                'count' => Borrowing::whereYear('borrow_date', $currentYear)
                    ->whereMonth('borrow_date', $month)
                    ->count()
            ];
        }

        return view('admin.reports.index', compact(
            'statistics',
            'mostBorrowedBooks',
            'mostActiveUsers',
            'booksByCategory',
            'recentBorrowings',
            'outOfStockBooks',
            'monthlyBorrowings'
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

        // Apply month filter (quick filters)
        if ($request->has('month_filter') && $request->month_filter) {
            switch ($request->month_filter) {
                case 'this_month':
                    $query->whereYear('borrow_date', now()->year)
                          ->whereMonth('borrow_date', now()->month);
                    break;
                case 'last_month':
                    $lastMonth = now()->subMonth();
                    $query->whereYear('borrow_date', $lastMonth->year)
                          ->whereMonth('borrow_date', $lastMonth->month);
                    break;
                case 'this_year':
                    $query->whereYear('borrow_date', now()->year);
                    break;
            }
        }

        // Apply custom date range filter (overrides month filter if both provided)
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('borrow_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('borrow_date', '<=', $request->to_date);
        }

        // Apply status filter
        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->whereNull('return_date');
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('return_date');
            } elseif ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        }

        $borrowings = $query->orderBy('borrow_date', 'DESC')->paginate(20)->withQueryString();

        // Calculate statistics for the filtered results
        $stats = [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'borrowed' => (clone $query)->where('status', 'borrowed')->count(),
            'returned' => (clone $query)->where('status', 'returned')->count(),
            'overdue' => (clone $query)->where('status', 'overdue')->count(),
        ];

        return view('admin.reports.borrowings', compact('borrowings', 'stats'));
    }

    /**
     * Export Books Report to CSV
     */
    public function exportBooks()
    {
        $books = Book::with('category')
            ->withCount(['borrowings as total_borrowed'])
            ->withCount(['borrowings as active_borrowings' => function ($query) {
                $query->whereNull('return_date');
            }])
            ->get();

        $filename = 'books_report_' . date('Ymd_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($books) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Report title
            fputcsv($file, ['BOOKS REPORT - LIBRARY MANAGEMENT SYSTEM']);
            fputcsv($file, ['Generated: ' . date('d F Y, H:i:s')]);
            fputcsv($file, []); // Empty row
            
            // Table headers
            fputcsv($file, ['Title', 'ISBN', 'Author', 'Category', 'Publication Year', 'Stock', 'Total Borrowed', 'Currently Borrowed']);
            
            // Data rows
            foreach ($books as $book) {
                fputcsv($file, [
                    $book->title,
                    $book->isbn,
                    $book->author,
                    $book->category->name,
                    $book->publication_year,
                    $book->stock,
                    $book->total_borrowed,
                    $book->active_borrowings
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Users Report to CSV
     */
    public function exportUsers()
    {
        $users = User::where('is_admin', false)
            ->withCount(['borrowings as total_borrowed'])
            ->withCount(['borrowings as active_borrowings' => function ($query) {
                $query->whereNull('return_date');
            }])
            ->get();

        $filename = 'users_report_' . date('Ymd_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Report title
            fputcsv($file, ['USERS ACTIVITY REPORT - LIBRARY MANAGEMENT SYSTEM']);
            fputcsv($file, ['Generated: ' . date('d F Y, H:i:s')]);
            fputcsv($file, []); // Empty row
            
            // Table headers
            fputcsv($file, ['Name', 'Email', 'Member ID', 'Role', 'Registered Date', 'Total Borrowings', 'Active Borrowings']);
            
            // Data rows
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $user->member_id ?? '-',
                    $user->role ?? 'member',
                    $user->created_at->format('Y-m-d'),
                    $user->total_borrowed,
                    $user->active_borrowings
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Borrowings Report to CSV
     */
    public function exportBorrowings(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Determine filter period for filename and header
        $periodLabel = 'All Data';
        $filenamePeriod = 'all';
        
        // Apply same filters as borrowings report
        if ($request->has('month_filter') && $request->month_filter) {
            switch ($request->month_filter) {
                case 'this_month':
                    $query->whereYear('borrow_date', now()->year)
                          ->whereMonth('borrow_date', now()->month);
                    $periodLabel = now()->format('F Y');
                    $filenamePeriod = now()->format('M_Y');
                    break;
                case 'last_month':
                    $lastMonth = now()->subMonth();
                    $query->whereYear('borrow_date', $lastMonth->year)
                          ->whereMonth('borrow_date', $lastMonth->month);
                    $periodLabel = $lastMonth->format('F Y');
                    $filenamePeriod = $lastMonth->format('M_Y');
                    break;
                case 'this_year':
                    $query->whereYear('borrow_date', now()->year);
                    $periodLabel = 'Year ' . now()->year;
                    $filenamePeriod = now()->year;
                    break;
            }
        }

        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('borrow_date', '>=', $request->from_date);
            
            // Determine month name from from_date
            if ($request->has('to_date') && $request->to_date) {
                $fromDate = Carbon::parse($request->from_date);
                $toDate = Carbon::parse($request->to_date);
                
                // Check if it's a single month
                if ($fromDate->format('Y-m') === $toDate->format('Y-m')) {
                    $monthNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    $monthNum = $fromDate->format('m');
                    $periodLabel = $monthNames[$monthNum] . ' ' . $fromDate->year;
                    $filenamePeriod = $monthNames[$monthNum] . '_' . $fromDate->year;
                } else {
                    $periodLabel = $fromDate->format('d M Y') . ' - ' . $toDate->format('d M Y');
                    $filenamePeriod = $fromDate->format('Ymd') . '_to_' . $toDate->format('Ymd');
                }
            }
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('borrow_date', '<=', $request->to_date);
        }

        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->whereNull('return_date');
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('return_date');
            } elseif ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        }

        $borrowings = $query->orderBy('borrow_date', 'DESC')->get();

        $filename = 'borrowings_' . $filenamePeriod . '_' . date('Ymd_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($borrowings, $periodLabel) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Report title and period
            fputcsv($file, ['BORROWINGS REPORT - LIBRARY MANAGEMENT SYSTEM']);
            fputcsv($file, ['Period: ' . $periodLabel]);
            fputcsv($file, ['Generated: ' . date('d F Y, H:i:s')]);
            fputcsv($file, []); // Empty row
            
            // Table headers
            fputcsv($file, ['Member Name', 'Member ID', 'Book Title', 'ISBN', 'Borrow Date', 'Due Date', 'Return Date', 'Status', 'Fine', 'Duration (days)']);
            
            // Data rows
            foreach ($borrowings as $borrowing) {
                $borrowDate = Carbon::parse($borrowing->borrow_date);
                $returnDate = $borrowing->return_date ? Carbon::parse($borrowing->return_date) : null;
                $dueDate = $borrowing->due_date ? Carbon::parse($borrowing->due_date) : null;
                
                $duration = $returnDate 
                    ? $borrowDate->diffInDays($returnDate)
                    : $borrowDate->diffInDays(now());
                    
                fputcsv($file, [
                    $borrowing->user->name,
                    $borrowing->user->member_id ?? '-',
                    $borrowing->book->title,
                    $borrowing->book->isbn,
                    $borrowDate->format('Y-m-d'),
                    $dueDate ? $dueDate->format('Y-m-d') : '-',
                    $returnDate ? $returnDate->format('Y-m-d') : '-',
                    $borrowing->status,
                    $borrowing->fine ?? 0,
                    $duration
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Borrowings Report to Excel
     */
    public function exportBorrowingsExcel(Request $request)
    {
        // Validate required parameters
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $month = $request->input('month');
        $year = $request->input('year');

        // Get borrowings for the selected month and year
        $borrowings = \App\Models\Borrowing::with(['user', 'book'])
            ->whereYear('borrow_date', $year)
            ->whereMonth('borrow_date', $month)
            ->orderBy('borrow_date', 'DESC')
            ->get();

        // Create export instance and download
        $export = new \App\Exports\BorrowingsExport($borrowings, $month, $year);
        return $export->download();
    }
}
