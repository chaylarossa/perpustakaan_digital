<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{    /**
     * Display the welcome page with featured books
     */
    public function index()
    {
        // Get 4 most recent books with their categories
        $featuredBooks = Book::with('category')
            ->where('stock', '>', 0)  // Only show available books
            ->latest()
            ->take(4)
            ->get();
        
        // Get categories with books count
        $popularCategories = Category::withCount('books')
            ->orderBy('books_count', 'desc')
            ->take(6)
            ->get();
        
        // Get recently added books
        $recentBooks = Book::with('category')
            ->latest()
            ->take(8)
            ->get();
            
        // Get total stats for the library
        $stats = [
            'totalBooks' => Book::count(),
            'availableBooks' => Book::where('stock', '>', 0)->count(),
            'totalCategories' => Category::count()
        ];
        
        return view('welcome', compact('featuredBooks', 'popularCategories', 'recentBooks', 'stats'));
    }
}
