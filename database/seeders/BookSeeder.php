<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fictionId = Category::where('name', 'Fiction')->first()->id;
        $nonFictionId = Category::where('name', 'Non-Fiction')->first()->id;
        $sciFiId = Category::where('name', 'Science Fiction')->first()->id;
        $mysteryId = Category::where('name', 'Mystery')->first()->id;
        $biographyId = Category::where('name', 'Biography')->first()->id;
        $fantasyId = Category::where('name', 'Fantasy')->first()->id;
        $historyId = Category::where('name', 'History')->first()->id;
        $romanceId = Category::where('name', 'Romance')->first()->id;
        $selfHelpId = Category::where('name', 'Self-Help')->first()->id;
        $techId = Category::where('name', 'Technology')->first()->id;
        
        $books = [
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'category_id' => $fictionId,
                'description' => 'The unforgettable novel of a childhood in a sleepy Southern town and the crisis of conscience that rocked it.',
                'publication_year' => 1960,
                'publisher' => 'HarperCollins',
                'language' => 'English',
                'pages' => 336,
                'stock' => 10,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'category_id' => $fictionId,
                'description' => 'A dystopian social science fiction novel that examines the consequences of government overreach, totalitarianism, and mass surveillance.',
                'publication_year' => 1949,
                'publisher' => 'Signet Classics',
                'language' => 'English',
                'pages' => 328,
                'stock' => 8,
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'isbn' => '9780441172719',
                'category_id' => $sciFiId,
                'description' => 'Set on the desert planet Arrakis, Dune is the story of the boy Paul Atreides, heir to a noble family tasked with ruling an inhospitable world.',
                'publication_year' => 1965,
                'publisher' => 'Ace Books',
                'language' => 'English',
                'pages' => 896,
                'stock' => 5,
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'category_id' => $nonFictionId,
                'description' => 'A book that explores the history of the human species from the evolution of archaic human species in the Stone Age up to the twenty-first century.',
                'publication_year' => 2014,
                'publisher' => 'Harper',
                'language' => 'English',
                'pages' => 464,
                'stock' => 7,
            ],
            [
                'title' => 'The Silent Patient',
                'author' => 'Alex Michaelides',
                'isbn' => '9781250301697',
                'category_id' => $mysteryId,
                'description' => 'A woman shoots her husband five times and then never speaks another word. A criminal psychotherapist is determined to get her to talk and unravel the mystery of why she shot her husband.',
                'publication_year' => 2019,
                'publisher' => 'Celadon Books',
                'language' => 'English',
                'pages' => 336,
                'stock' => 4,
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'isbn' => '9781451648539',
                'category_id' => $biographyId,
                'description' => 'The exclusive biography of Steve Jobs, based on over forty interviews with Jobs conducted over two years.',
                'publication_year' => 2011,
                'publisher' => 'Simon & Schuster',
                'language' => 'English',
                'pages' => 656,
                'stock' => 6,
            ],
            [
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'author' => 'J.K. Rowling',
                'isbn' => '9780590353427',
                'category_id' => $fantasyId,
                'description' => 'The first novel in the Harry Potter series follows Harry Potter, a young wizard who discovers his magical heritage as he makes close friends and a few enemies in his first year at the Hogwarts School of Witchcraft and Wizardry.',
                'publication_year' => 1997,
                'publisher' => 'Scholastic',
                'language' => 'English',
                'pages' => 309,
                'stock' => 12,
            ],
            [
                'title' => 'A People\'s History of the United States',
                'author' => 'Howard Zinn',
                'isbn' => '9780062397348',
                'category_id' => $historyId,
                'description' => 'A history of the United States from the perspective of those whose plight has been largely omitted from most histories.',
                'publication_year' => 1980,
                'publisher' => 'Harper & Row',
                'language' => 'English',
                'pages' => 784,
                'stock' => 3,
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '9780141439518',
                'category_id' => $romanceId,
                'description' => 'A romantic novel of manners that follows the character development of Elizabeth Bennet, who learns about the repercussions of hasty judgments and eventually comes to appreciate the difference between superficial goodness and actual goodness.',
                'publication_year' => 1813,
                'publisher' => 'Penguin Classics',
                'language' => 'English',
                'pages' => 416,
                'stock' => 8,
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'category_id' => $selfHelpId,
                'description' => 'A guide to building good habits and breaking bad ones, focusing on small changes that lead to remarkable results.',
                'publication_year' => 2018,
                'publisher' => 'Avery',
                'language' => 'English',
                'pages' => 320,
                'stock' => 9,
            ],
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'category_id' => $techId,
                'description' => 'A book about programming practice that focuses on the principles, patterns, and practices of writing clean code.',
                'publication_year' => 2008,
                'publisher' => 'Prentice Hall',
                'language' => 'English',
                'pages' => 464,
                'stock' => 5,
            ],
            [
                'title' => 'The Pragmatic Programmer: Your Journey to Mastery',
                'author' => 'Andrew Hunt, David Thomas',
                'isbn' => '9780201616224',
                'category_id' => $techId,
                'description' => 'A guide to software development that presents a collection of tips to improve the programming process.',
                'publication_year' => 1999,
                'publisher' => 'Addison-Wesley Professional',
                'language' => 'English',
                'pages' => 352,
                'stock' => 4,
            ]
        ];

        foreach ($books as $book) {
            Book::create([
                'title' => $book['title'],
                'slug' => Str::slug($book['title']),
                'author' => $book['author'],
                'isbn' => $book['isbn'],
                'category_id' => $book['category_id'],
                'description' => $book['description'],
                'publication_year' => $book['publication_year'],
                'publisher' => $book['publisher'],
                'language' => $book['language'],
                'pages' => $book['pages'],
                'stock' => $book['stock'],
            ]);
        }
    }
}
