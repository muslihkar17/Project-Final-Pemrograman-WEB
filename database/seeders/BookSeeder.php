<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run()
    {
        // Data awal untuk tabel books
        $books = [
            [
                'title' => 'Laravel for Beginners',
                'author' => 'John Doe',
                'publisher' => 'Tech Books',
                'year' => 2023,
                'category' => 'Programming',  // Menambahkan kategori
                'quantity' => 10,
            ],
            [
                'title' => 'Mastering PHP',
                'author' => 'Jane Smith',
                'publisher' => 'Code Publishing',
                'year' => 2022,
                'category' => 'Programming',  // Menambahkan kategori
                'quantity' => 15,
            ],
            [
                'title' => 'Web Development with Laravel',
                'author' => 'Mark Lee',
                'publisher' => 'Developer Books',
                'year' => 2021,
                'category' => 'Web Development',  // Menambahkan kategori
                'quantity' => 8,
            ],
            [
                'title' => 'Design Patterns in PHP',
                'author' => 'Emily Clark',
                'publisher' => 'Code Masters',
                'year' => 2020,
                'category' => 'Programming',  // Menambahkan kategori
                'quantity' => 5,
            ],
        ];

        // Masukkan data ke dalam tabel books
        foreach ($books as $book) {
            Book::create($book);
        }
    }
}

