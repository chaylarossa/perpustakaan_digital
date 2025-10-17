<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'publisher',
        'isbn',
        'category_id',
        'description',
        'publication_year',
        'stock',
        'cover_image',
        'language',
        'pages',
        'shelf_number'
    ];

    /**
     * Get the category that owns the book.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the borrowings for the book.
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
    
    /**
     * Check if the book is available for borrowing.
     */
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }
    
    /**
     * Get the cover image URL attribute.
     * 
     * @return string
     */
    public function getCoverImageUrlAttribute(): string
    {
        if (!$this->cover_image) {
            return route('book.placeholder', $this->id);
        }
        
        return asset('storage/' . $this->cover_image);
    }
}
