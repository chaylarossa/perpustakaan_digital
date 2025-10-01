<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Book::query()->with('category');

        // Apply filtering if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('year') && $request->year) {
            $query->where('publication_year', $request->year);
        }
        
        if ($request->has('language') && $request->language) {
            $query->where('language', $request->language);
        }
        
        if ($request->has('availability') && $request->availability == 'available') {
            $query->where('stock', '>', 0);
        } elseif ($request->has('availability') && $request->availability == 'unavailable') {
            $query->where('stock', 0);
        }

        // Order by
        $orderBy = $request->order_by ?? 'created_at';
        $direction = $request->direction ?? 'desc';
        $query->orderBy($orderBy, $direction);

        $books = $query->paginate(12)->withQueryString();
        $categories = \App\Models\Category::all();
        
        // Get unique publication years and languages for filters
        $years = \App\Models\Book::distinct()->orderBy('publication_year', 'desc')->pluck('publication_year');
        $languages = \App\Models\Book::distinct()->orderBy('language')->pluck('language');

        return view('books.index', compact('books', 'categories', 'years', 'languages'));
    }

    /**
     * Display a listing of books for admin.
     */
    public function adminIndex(Request $request)
    {
        $query = \App\Models\Book::query()->with('category');

        // Apply filtering if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Order by
        $orderBy = $request->order_by ?? 'created_at';
        $direction = $request->direction ?? 'desc';
        $query->orderBy($orderBy, $direction);

        $books = $query->paginate(20)->withQueryString();
        $categories = \App\Models\Category::all();

        return view('admin.books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'isbn' => 'required|unique:books|max:255',
            'category_id' => 'required|exists:categories,id',
            'publication_year' => 'required|integer|min:1800|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|max:2048',
            'description' => 'nullable',
            'publisher' => 'nullable|max:255',
            'language' => 'nullable|max:50',
            'pages' => 'nullable|integer|min:1',
        ]);

        $book = new \App\Models\Book($request->except('cover_image', 'slug'));
        
        // Generate slug
        $book->slug = \Illuminate\Support\Str::slug($request->title);
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        
        $book->save();
        
        return redirect()->route('admin.books.index', ['category' => $book->category_id])->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = \App\Models\Book::with('category')->findOrFail($id);
        
        // Check if the book is being borrowed
        $isBeingBorrowed = false;
        if (auth()->check()) {
            $isBeingBorrowed = \App\Models\Borrowing::where('book_id', $book->id)
                ->where('user_id', auth()->id())
                ->whereNull('return_date')
                ->exists();
        }
        
        // Get similar books based on category
        $similarBooks = \App\Models\Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
            
        // Get books by the same author
        $booksByAuthor = \App\Models\Book::where('author', $book->author)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();
            
        return view('books.show', compact('book', 'isBeingBorrowed', 'similarBooks', 'booksByAuthor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = \App\Models\Book::findOrFail($id);
        $categories = \App\Models\Category::all();
        
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = \App\Models\Book::findOrFail($id);
        
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'isbn' => 'required|max:255|unique:books,isbn,' . $book->id,
            'category_id' => 'required|exists:categories,id',
            'publication_year' => 'required|integer|min:1800|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|max:2048',
            'description' => 'nullable',
            'publisher' => 'nullable|max:255',
            'language' => 'nullable|max:50',
            'pages' => 'nullable|integer|min:1',
        ]);

        $book->fill($request->except('cover_image', 'slug'));
        
        // Generate slug
        $book->slug = \Illuminate\Support\Str::slug($request->title);
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if it exists
            if ($book->cover_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($book->cover_image);
            }
            
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        
        $book->save();
        
        return redirect()->route('admin.books.index', ['category' => $book->category_id])->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = \App\Models\Book::findOrFail($id);
        
        // Check if the book is currently borrowed
        $isBorrowed = \App\Models\Borrowing::where('book_id', $book->id)
            ->whereNull('return_date')
            ->exists();
            
        if ($isBorrowed) {
            return back()->with('error', 'Cannot delete book because it is currently borrowed.');
        }
        
        // Delete cover image if it exists
        if ($book->cover_image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($book->cover_image);
        }
        
        $book->delete();
        
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
