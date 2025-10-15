<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;

class LibrarianController extends Controller
{
    /**
     * Display the librarian dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'pending_borrowings' => Borrowing::where('status', 'pending')->count(),
            'approved_borrowings' => Borrowing::where('status', 'approved')->count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'overdue')->count(),
        ];

        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('librarian.dashboard', compact('stats', 'recentBorrowings'));
    }

    /**
     * Display all borrowing requests.
     */
    public function borrowings(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%");
                });
            });
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('librarian.borrowings.index', compact('borrowings'));
    }

    /**
     * Process a borrowing (approve and hand out the book).
     */
    public function processBorrowing(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Only approved borrowings can be processed.');
        }

        $borrowing->status = 'borrowed';
        $borrowing->borrow_date = now();
        $borrowing->save();

        // Decrease book stock
        $book = $borrowing->book;
        $book->stock -= 1;
        $book->save();

        return back()->with('success', 'Book has been handed out to the member.');
    }

    /**
     * Process a return - DISABLED
     * Note: Only members can return their own books. 
     * Librarians and admins cannot return books on behalf of members.
     */
    public function processReturn(Request $request, Borrowing $borrowing)
    {
        return back()->with('error', 'Only the member who borrowed this book can return it. Librarians cannot return books on behalf of members. Please ask the member to return the book themselves through their account.');
    }

    /**
     * Process a loan extension.
     */
    public function extendLoan(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed' && $borrowing->status !== 'overdue') {
            return back()->with('error', 'Only borrowed or overdue books can be extended.');
        }

        $request->validate([
            'days' => 'required|integer|min:1|max:14'
        ]);

        $borrowing->due_date = \Carbon\Carbon::parse($borrowing->due_date)->addDays($request->days);
        
        // If was overdue, change status back to borrowed
        if ($borrowing->status === 'overdue') {
            $borrowing->status = 'borrowed';
        }
        
        $borrowing->save();

        return back()->with('success', "Loan extended by {$request->days} days.");
    }

    /**
     * Search member by member ID
     */
    public function searchMember(Request $request)
    {
        $request->validate([
            'member_id' => 'required|string'
        ]);

        $member = User::where('member_id', $request->member_id)->first();

        if (!$member) {
            return back()->with('error', 'Member ID not found.');
        }

        // Check active borrowings
        $activeBorrowings = Borrowing::where('user_id', $member->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->with('book')
            ->get();

        // Get pending requests for this member
        $pendingRequests = Borrowing::where('user_id', $member->id)
            ->where('status', 'pending')
            ->with('book')
            ->get();

        return back()->with([
            'member' => $member,
            'activeBorrowings' => $activeBorrowings,
            'pendingRequests' => $pendingRequests
        ]);
    }

    /**
     * Approve borrowing request after ID verification
     */
    public function approveBorrowing(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be approved.');
        }

        // Check book stock availability
        if ($borrowing->book->stock <= 0) {
            // Add librarian note about unavailability
            $borrowing->librarian_notes = $request->librarian_notes ?? 'Buku tidak tersedia saat ini. Stok habis. Silakan pilih buku lain atau tunggu hingga buku dikembalikan oleh peminjam lain.';
            $borrowing->status = 'rejected';
            $borrowing->save();
            
            return back()->with('warning', 'Book stock is unavailable. Rejection note has been sent to the member.');
        }

        // Check if member has overdue books
        $hasOverdue = Borrowing::where('user_id', $borrowing->user_id)
            ->where('status', 'overdue')
            ->exists();

        if ($hasOverdue) {
            return back()->with('error', 'Cannot approve. Member has overdue books that need to be returned first.');
        }

        $borrowing->status = 'approved';
        $borrowing->approved_by = auth()->id();
        $borrowing->approved_at = now();
        
        // Add librarian note if provided
        if ($request->librarian_notes) {
            $borrowing->librarian_notes = $request->librarian_notes;
        }
        
        $borrowing->save();

        return back()->with('success', 'Borrowing request approved. Member can collect the book.');
    }

    /**
     * Reject borrowing request with notes
     */
    public function rejectBorrowing(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        $request->validate([
            'librarian_notes' => 'required|string|max:1000'
        ], [
            'librarian_notes.required' => 'Please provide a reason for rejection.'
        ]);

        $borrowing->status = 'rejected';
        $borrowing->librarian_notes = $request->librarian_notes;
        $borrowing->save();

        return back()->with('success', 'Borrowing request has been rejected with notes.');
    }
}

