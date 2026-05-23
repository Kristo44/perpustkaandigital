<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Belajar Laravel',
            'author' => 'John Doe',
            'isbn' => '1234567890',
            'status' => 'available',
        ]);

        Book::create([
            'title' => 'PHP untuk Pemula',
            'author' => 'Jane Smith',
            'isbn' => '0987654321',
            'status' => 'available',
        ]);

        Book::create([
            'title' => 'Database MySQL',
            'author' => 'Bob Johnson',
            'isbn' => '1122334455',
            'status' => 'available',
        ]);
    }
}