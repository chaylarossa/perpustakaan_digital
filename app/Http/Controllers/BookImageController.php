<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookImageController extends Controller
{
    /**
     * Get a placeholder image for a book
     */
    public function placeholder($id)
    {
        $book = Book::findOrFail($id);
        
        // Generate a placeholder image with the book title
        $width = 300;
        $height = 450;
        
        // Create the image
        $img = imagecreatetruecolor($width, $height);
        
        // Set colors
        $bgColor = imagecolorallocate($img, 41, 65, 171); // Primary color
        $textColor = imagecolorallocate($img, 255, 255, 255);
        
        // Fill the background
        imagefill($img, 0, 0, $bgColor);
        
        // Add book title
        $title = $book->title;
        if (strlen($title) > 30) {
            $title = substr($title, 0, 27) . '...';
        }
        
        // Center the text
        $fontSize = 5;
        $textWidth = imagefontwidth($fontSize) * strlen($title);
        $textX = ($width - $textWidth) / 2;
        
        // Add text
        imagestring($img, $fontSize, $textX, $height/2 - 10, $title, $textColor);
        
        // Add author name
        $author = "by " . $book->author;
        $authorWidth = imagefontwidth(3) * strlen($author);
        $authorX = ($width - $authorWidth) / 2;
        imagestring($img, 3, $authorX, $height/2 + 20, $author, $textColor);
        
        // Output the image
        header('Content-Type: image/png');
        imagepng($img);
        imagedestroy($img);
        exit;
    }
}
