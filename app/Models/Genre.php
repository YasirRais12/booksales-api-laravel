<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
       [
            'id' => 1,
            'name' => 'Fiksi',
            'description' => 'Genre fiksi mencakup karya-karya yang dibuat berdasarkan imajinasi penulis. Cerita dalam genre ini tidak harus didasarkan pada fakta nyata, dan sering kali melibatkan elemen-elemen seperti karakter, plot, dan latar yang sepenuhnya fiktif.'
        ],
        ['id' => 2, 'name' => 'Non-Fiksi', 'description' => 'Genre non-fiksi mencakup karya-karya yang didasarkan pada fakta nyata dan informasi yang dapat diverifikasi. Buku-buku dalam genre ini sering kali berfokus pada topik-topik seperti sejarah, biografi, sains, dan panduan praktis.'],
        ['id' => 3, 'name' => 'Misteri' , 'description' => 'Genre misteri mencakup cerita-cerita yang berfokus pada pemecahan teka-teki atau kejahatan. Buku-buku dalam genre ini sering kali melibatkan detektif, penyelidikan, dan plot yang penuh dengan ketegangan dan kejutan.'],
        ['id' => 4, 'name' => 'Fantasi' , 'description' => 'Genre fantasi mencakup karya-karya yang melibatkan elemen-elemen magis, makhluk mitos, dan dunia yang sepenuhnya imajinatif. Buku-buku dalam genre ini sering kali membawa pembaca ke dalam petualangan epik di dunia yang penuh dengan keajaiban.'],
        ['id' => 5, 'name' => 'Romantis' , 'description' => 'Genre romantis mencakup cerita-cerita yang berfokus pada hubungan cinta antara karakter utama. Buku-buku dalam genre ini sering kali menggambarkan perjalanan emosional, konflik, dan kebahagiaan yang terkait dengan cinta dan hubungan.'],
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}
