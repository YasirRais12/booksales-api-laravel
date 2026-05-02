<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author ::create([
            'name' => 'J.K. Rowling',
            'photo' => 'https://example.com/photos/jk_rowling.jpg',
            'bio' => 'J.K. Rowling adalah penulis terkenal yang dikenal dengan seri buku Harry Potter. Dia telah memenangkan banyak penghargaan dan bukunya telah diterjemahkan ke dalam berbagai bahasa di seluruh dunia.'
        ]);

        Author ::create([
            'name' => 'George R.R. Martin',
            'photo' => 'https://example.com/photos/george_rr_martin.jpg',
            'bio' => 'George R.R. Martin adalah penulis terkenal yang dikenal dengan seri buku A Song of Ice and Fire, yang diadaptasi menjadi serial televisi Game of Thrones. Dia telah memenangkan banyak penghargaan dan bukunya telah diterjemahkan ke dalam berbagai bahasa di seluruh dunia.'
        ]);

        Author ::create([
            'name' => 'Agatha Christie',
            'photo' => 'https://example.com/photos/agatha_christie.jpg',
            'bio' => 'Agatha Christie adalah penulis terkenal yang dikenal dengan novel-novel misteri dan detektifnya. Dia telah memenangkan banyak penghargaan dan bukunya telah diterjemahkan ke dalam berbagai bahasa di seluruh dunia.'
        ]);

        Author ::create([
            'name' => 'J.R.R. Tolkien',
            'photo' => 'https://example.com/photos/jrr_tolkien.jpg',
            'bio' => 'J.R.R. Tolkien adalah penulis terkenal yang dikenal dengan novel-novel fantasi seperti The Lord of the Rings dan The Hobbit. Dia telah memenangkan banyak penghargaan dan bukunya telah diterjemahkan ke dalam berbagai bahasa di seluruh dunia.'
        ]);

        Author ::create([
            'name' => 'Jane Austen',
            'photo' => 'https://example.com/photos/jane_austen.jpg',
            'bio' => 'Jane Austen adalah penulis terkenal yang dikenal dengan novel-novel romantis seperti Pride and Prejudice dan Sense and Sensibility. Dia telah memenangkan banyak penghargaan dan bukunya telah diterjemahkan ke dalam berbagai bahasa di seluruh dunia.'
        ]);

        
    }
}
