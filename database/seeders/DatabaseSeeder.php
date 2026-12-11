<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Noli Me Tangere', 'Jose Rizal', '9780000000001', 'Fiction'],
            ['El Filibusterismo', 'Jose Rizal', '9780000000002', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', '9780000000003', 'Fiction'],
            ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780000000004', 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', '9780000000005', 'Science'],
            ['Cosmos', 'Carl Sagan', '9780000000006', 'Science'],
            ['Clean Code', 'Robert C. Martin', '9780000000007', 'IT'],
            ['The Pragmatic Programmer', 'Andrew Hunt', '9780000000008', 'IT'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', '9780000000009', 'IT'],
            ['Laravel Up & Running', 'Matt Stauffer', '9780000000010', 'IT'],
            ['Sapiens', 'Yuval Noah Harari', '9780000000011', 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', '9780000000012', 'History'],
            ['Calculus', 'James Stewart', '9780000000013', 'Math'],
            ['Discrete Mathematics', 'Kenneth Rosen', '9780000000014', 'Math'],
            ['Pride and Prejudice', 'Jane Austen', '9780000000015', 'Literature'],
        ];

        $books = collect($data)->map(fn ($b) => Book::create([
            'title' => $b[0],
            'author' => $b[1],
            'isbn' => $b[2],
            'category' => $b[3],
            'copies_available' => 3,
        ]));

        // 3 returned
        foreach ($books->slice(0, 3) as $book) {
            Borrowing::factory()->returned()->create(['book_id' => $book->id]);
        }

        // 4 currently borrowed
        foreach ($books->slice(3, 4) as $book) {
            Borrowing::factory()->create(['book_id' => $book->id]);
            $book->decrement('copies_available');
        }

        // 3 overdue
        foreach ($books->slice(7, 3) as $book) {
            Borrowing::factory()->overdue()->create(['book_id' => $book->id]);
            $book->decrement('copies_available');
        }
    }
}