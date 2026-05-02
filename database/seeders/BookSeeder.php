<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book ::create([
            'title' => 'Harry Potter and the Sorcerer\'s Stone',
            'description' => 'Buku pertama dalam seri Harry Potter yang mengikuti petualangan seorang anak yatim piatu yang menemukan bahwa dia adalah seorang penyihir.',
            'price' => 90000,
            'stock' => 100,
            'cover_photo' => 'https://example.com/covers/harry_potter_1.jpg',
            'genre_id' => 1, // Fiksi
            'author_id' => 1, // J.K. Rowling
        ]);

        Book ::create([
            'title' => 'A Game of Thrones',
            'description' => 'Buku pertama dalam seri A Song of Ice and Fire yang mengikuti intrik politik dan peperangan di dunia fantasi Westeros.',
            'price' => 80000,
            'stock' => 50,
            'cover_photo' => 'https://example.com/covers/game_of_thrones.jpg',
            'genre_id' => 1, // Fiksi
            'author_id' => 2, // George R.R. Martin
        ]);

        Book ::create([
            'title' => 'A Game of Thrones',
            'description' => 'Buku pertama dalam seri A Song of Ice and Fire yang mengikuti intrik politik dan peperangan di dunia fantasi Westeros.',
            'price' => 80000,
            'stock' => 50,
            'cover_photo' => 'https://example.com/covers/game_of_thrones.jpg',
            'genre_id' => 1, // Fiksi
            'author_id' => 2, // George R.R. Martin
        ]);

        Book ::create([
            'title' => 'Murder on the Orient Express',
            'description' => 'Novel misteri klasik karya Agatha Christie tentang Hercule Poirot yang menyelidiki pembunuhan di dalam kereta mewah.',
            'price' => 350000,
            'stock' => 70,
            'cover_photo' => 'https://example.com/covers/orient_express.jpg',
            'genre_id' => 3, // Misteri
            'author_id' => 3, // Agatha Christie
        ]);

        Book ::create([
            'title' => 'The Hobbit',
            'description' => 'Petualangan billy Hobbit bernama Bilbo Baggins ke dunia Middle-earth bersama para kurcaci dan Gandalf.',
            'price' => 60000,
            'stock' => 60,
            'cover_photo' => 'https://example.com/covers/the_hobbit.jpg',
            'genre_id' => 1, // Fiksi
            'author_id' => 4, // J.R.R. Tolkien
        ]);

        Book ::create([
            'title' => 'Pride and Prejudice',
            'description' => 'Novel romantis klasik oleh Jane Austen yang mengikuti kisah Elizabeth Bennet dan Mr. Darcy.',
            'price' => 50000,
            'stock' => 40,
            'cover_photo' => 'https://example.com/covers/pride_and_prejudice.jpg',
            'genre_id' => 1, // Fiksi
            'author_id' => 5, // Jane Austen
        ]);
    }
}
