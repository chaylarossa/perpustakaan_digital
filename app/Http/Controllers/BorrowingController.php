<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Borrowing::with(['user', 'book']);

        // Apply filtering
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('book', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Order by
        $orderBy = $request->order_by ?? 'created_at';
        $direction = $request->direction ?? 'desc';
        $query->orderBy($orderBy, $direction);

        $borrowings = $query->paginate(15);
        
        return view('borrowings.admin.index', compact('borrowings'));
    }
    
    /**
     * Display a listing of the user's own borrowings.
     */
    public function userBorrowings()
    {
        $activeBorrowings = \App\Models\Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->whereNull('return_date')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $historyBorrowings = \App\Models\Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->where(function($query) {
                $query->whereNotNull('return_date')
                      ->orWhere('status', 'rejected');
            })
            ->orderBy('updated_at', 'desc')
            ->paginate(10);
        
        return view('borrowings.user', compact('activeBorrowings', 'historyBorrowings'));
    }

    /**
     * Borrow a book
     */
    public function borrow(string $bookId)
    {
        // Check if user is admin - admins cannot borrow books
        if (auth()->user()->isAdmin()) {
            return back()->with('error', 'Administrators cannot borrow books. This feature is for library members only.');
        }
        
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Check if book is available
        if ($book->stock <= 0) {
            return back()->with('error', 'Book is not available for borrowing.');
        }
        
        // Check if user already has this book (pending or active)
        $alreadyBorrowed = \App\Models\Borrowing::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->exists();
            
        if ($alreadyBorrowed) {
            return back()->with('error', 'You already have an active or pending request for this book.');
        }
        
        // Create borrowing request with pending status
        $borrowing = new \App\Models\Borrowing([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(14), // 14 days borrowing period
            'status' => 'pending'
        ]);
        
        $borrowing->save();
        
        return redirect()->route('user.borrowings')->with('success', 'Borrowing request submitted successfully. Please wait for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    /**
     * Return a borrowed book
     */
    public function return(string $id)
    {
        $borrowing = \App\Models\Borrowing::findOrFail($id);
        
        // Check if book belongs to user
        if ($borrowing->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return back()->with('error', 'You are not authorized to return this book.');
        }
        
        // Check if book is not already returned
        if ($borrowing->return_date) {
            return back()->with('error', 'This book has already been returned.');
        }
        
        // Update borrowing record
        $borrowing->return_date = now();
        $borrowing->status = 'returned';
        $borrowing->save();
        
        // Increase book stock
        $book = $borrowing->book;
        $book->stock += 1;
        $book->save();
        
        return back()->with('success', 'Book returned successfully.');
    }
    
    /**
     * Approve a borrowing request (Admin only)
     */
    public function approve(string $id)
    {
        $borrowing = \App\Models\Borrowing::findOrFail($id);
        
        // Check if request is still pending
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }
        
        $book = $borrowing->book;
        
        // Check if book is still available
        if ($book->stock <= 0) {
            return back()->with('error', 'Book is no longer available.');
        }
        
        // Approve the borrowing
        $borrowing->status = 'approved';
        $borrowing->approved_by = auth()->id();
        $borrowing->approved_at = now();
        $borrowing->save();
        
        // Decrease book stock
        $book->stock -= 1;
        $book->save();
        
        return back()->with('success', 'Borrowing request approved successfully.');
    }
    
    /**
     * Reject a borrowing request (Admin only)
     */
    public function reject(Request $request, string $id)
    {
        $borrowing = \App\Models\Borrowing::findOrFail($id);
        
        // Check if request is still pending
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }
        
        // Reject the borrowing
        $borrowing->status = 'rejected';
        $borrowing->approved_by = auth()->id();
        $borrowing->approved_at = now();
        $borrowing->rejection_reason = $request->input('reason', 'No reason provided');
        $borrowing->save();
        
        return back()->with('success', 'Borrowing request rejected.');
    }
}
