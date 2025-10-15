<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        // Auto-generate member_id if user is member but doesn't have one
        $user = auth()->user();
        if ($user->isMember() && !$user->member_id) {
            $user->generateMemberId();
            $user->refresh(); // Refresh to get updated member_id
        }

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
     * Show borrowing request form
     */
    public function create(string $bookId)
    {
        // Check if user is admin or librarian - only members can borrow books
        if (auth()->user()->isAdmin() || auth()->user()->isLibrarian()) {
            return back()->with('error', 'Only library members can borrow books. This feature is not available for administrators and librarians.');
        }
        
        // Check if user has unreturned books (check any active borrowing without return date)
        $hasUnreturnedBooks = \App\Models\Borrowing::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->whereNull('return_date')
            ->exists();
            
        if ($hasUnreturnedBooks) {
            return back()->with('error', 'You cannot borrow new books until you return all your current borrowed books.');
        }
        
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Check if book stock is sufficient
        if ($book->stock <= 0) {
            return back()->with('error', 'Book is not available for borrowing.');
        }
        
        // Check how many copies are currently borrowed (not returned yet)
        $borrowedCount = \App\Models\Borrowing::where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->whereNull('return_date')
            ->count();
        
        // If all copies are borrowed, book is not available
        if ($borrowedCount >= $book->stock) {
            return back()->with('error', 'All copies of this book are currently borrowed. Please try again later.');
        }
        
        // Check if user already has this book (pending or active)
        $alreadyBorrowed = \App\Models\Borrowing::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->exists();
            
        if ($alreadyBorrowed) {
            return back()->with('error', 'You already have an active or pending request for this book.');
        }
        
        return view('borrowings.create', compact('book'));
    }

    /**
     * Submit borrowing request
     */
    public function borrow(Request $request, string $bookId)
    {
        // Validate request
        $request->validate([
            'notes' => 'nullable|string|max:500',
            'agree_terms' => 'required|accepted'
        ], [
            'agree_terms.required' => 'Anda harus menyetujui syarat dan ketentuan.',
            'agree_terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.'
        ]);

        // Check if user is admin or librarian - only members can borrow books
        if (auth()->user()->isAdmin() || auth()->user()->isLibrarian()) {
            return back()->with('error', 'Only library members can borrow books. This feature is not available for administrators and librarians.');
        }
        
        // Check if user has unreturned books (check any active borrowing without return date)
        $hasUnreturnedBooks = \App\Models\Borrowing::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->whereNull('return_date')
            ->exists();
            
        if ($hasUnreturnedBooks) {
            return back()->with('error', 'You cannot borrow new books until you return all your current borrowed books.');
        }
        
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Check if book stock is sufficient
        if ($book->stock <= 0) {
            return back()->with('error', 'Book is not available for borrowing.');
        }
        
        // Check how many copies are currently borrowed (not returned yet)
        $borrowedCount = \App\Models\Borrowing::where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->whereNull('return_date')
            ->count();
        
        // If all copies are borrowed, book is not available
        if ($borrowedCount >= $book->stock) {
            return back()->with('error', 'All copies of this book are currently borrowed. Please try again later.');
        }
        
        // Check if user already has this book (pending or active)
        $alreadyBorrowed = \App\Models\Borrowing::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->exists();
            
        if ($alreadyBorrowed) {
            return back()->with('error', 'You already have an active or pending request for this book.');
        }
        
        // Automatically upgrade user to member role when first borrowing
        $user = auth()->user();
        if (!$user->isMember() && !$user->isAdmin() && !$user->isLibrarian()) {
            $user->role = 'member';
            
            // Generate unique member ID if not exists
            if (!$user->member_id) {
                $user->member_id = 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT);
            }
            
            $user->save();
        }
        
        // Create borrowing request with pending status
        $borrowing = new \App\Models\Borrowing([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(14), // 14 days borrowing period
            'status' => 'pending',
            'user_notes' => $request->notes
        ]);
        
        $borrowing->save();
        
        return redirect()->route('user.borrowings')->with('success', 'Borrowing request submitted successfully. Please wait for librarian approval. Your Member ID: ' . $user->member_id);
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
        
        // Only the user who borrowed the book can return it
        // Admin and librarian cannot return books on behalf of users
        if ($borrowing->user_id !== auth()->id()) {
            return back()->with('error', 'Only the member who borrowed this book can return it. Admin and librarian cannot return books on behalf of users.');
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
