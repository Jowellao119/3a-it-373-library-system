<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Noli Me Tangere', 'author' => 'Jose Rizal', 'category' => 'Filipiniana', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Florante at Laura', 'author' => 'Francisco Balagtas', 'category' => 'Poetry', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'El Filibusterismo', 'author' => 'Jose Rizal', 'category' => 'Filipiniana', 'total_copies' => 1, 'available_copies' => 0],
            ['title' => 'Banaag at Sikat', 'author' => 'Lope K. Santos', 'category' => 'Filipiniana', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Mga Ibong Mandaragit', 'author' => 'Amado V. Hernandez', 'category' => 'Historical Fiction', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Little Prince', 'author' => 'Antoine de Saint-Exupery', 'category' => 'Classics', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'category' => 'Romance', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => '1984', 'author' => 'George Orwell', 'category' => 'Dystopian', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'category' => 'Drama', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Harry Potter and the Philosophers Stone', 'author' => 'J. K. Rowling', 'category' => 'Fantasy', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'category' => 'Literary Fiction', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'category' => 'Adventure', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Hobbit', 'author' => 'J. R. R. Tolkien', 'category' => 'Fantasy', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Animal Farm', 'author' => 'George Orwell', 'category' => 'Political Fiction', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Jane Eyre', 'author' => 'Charlotte Bronte', 'category' => 'Romance', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Little Women', 'author' => 'Louisa May Alcott', 'category' => 'Classics', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Catcher in the Rye', 'author' => 'J. D. Salinger', 'category' => 'Young Adult', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Book Thief', 'author' => 'Markus Zusak', 'category' => 'Historical Fiction', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'The Giver', 'author' => 'Lois Lowry', 'category' => 'Dystopian', 'total_copies' => 1, 'available_copies' => 1],
            ['title' => 'Around the World in Eighty Days', 'author' => 'Jules Verne', 'category' => 'Science Fiction', 'total_copies' => 1, 'available_copies' => 1],
        ];

        foreach ($books as $bookData) {
            $category = Category::firstOrCreate([
                'name' => $bookData['category'],
            ]);

            Book::firstOrCreate(
                ['title' => $bookData['title']],
                [
                    'author' => $bookData['author'],
                    'category_id' => $category->id,
                    'total_copies' => $bookData['total_copies'],
                    'available_copies' => $bookData['available_copies'],
                ]
            );
        }
    }
}
