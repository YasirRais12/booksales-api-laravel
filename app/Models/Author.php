<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
   private $authors = [
        ['id' => 1, 'name' => 'J.K. Rowling', 'photo' => 'jk_rowling.jpg', 'bio' => 'J.K. Rowling adalah seorang penulis asal Inggris yang terkenal dengan seri novel Harry Potter. Seri ini telah menjadi salah satu karya sastra paling populer di dunia, mengisahkan petualangan seorang penyihir muda bernama Harry Potter dan teman-temannya di sekolah sihir Hogwarts. Rowling telah menerima banyak penghargaan atas karyanya, termasuk Order of the British Empire (OBE) dan berbagai penghargaan sastra internasional.'],
        ['id' => 2, 'name' => 'George R.R. Martin', 'photo' => 'george_rr_martin.jpg', 'bio' => 'George R.R. Martin adalah seorang penulis asal Amerika Serikat yang terkenal dengan seri novel fantasi epik "A Song of Ice and Fire", yang diadaptasi menjadi serial televisi populer "Game of Thrones". Martin dikenal karena gaya penulisannya yang kompleks, karakter yang mendalam, dan plot yang penuh intrik. Karyanya telah mendapatkan banyak penghargaan, termasuk Hugo, Nebula, dan Bram Stoker Awards.'],
        ['id' => 3, 'name' => 'Agatha Christie', 'photo' => 'agatha_christie.jpg', 'bio' => 'Agatha Christie adalah seorang penulis asal Inggris yang dikenal sebagai "Ratu Misteri". Dia adalah salah satu penulis paling produktif dan terkenal dalam genre misteri, dengan lebih dari 60 novel dan 14 kumpulan cerita pendek. Karyanya yang paling terkenal termasuk seri Hercule Poirot dan Miss Marple. Christie telah menerima banyak penghargaan atas kontribusinya dalam dunia sastra, termasuk Order of the British Empire (OBE) dan berbagai penghargaan sastra internasional.'],
        [ 'id' => 4, 'name' => 'J.R.R. Tolkien', 'photo' => 'jrr_tolkien.jpg', 'bio' => 'J.R.R. Tolkien adalah seorang penulis asal Inggris yang terkenal dengan karya-karya fantasi epik seperti "The Hobbit" dan "The Lord of the Rings". Tolkien dikenal sebagai salah satu pendiri genre fantasi modern, dengan dunia yang kaya akan mitologi, bahasa, dan karakter yang mendalam. Karyanya telah mendapatkan banyak penghargaan, termasuk Order of the British Empire (OBE) dan berbagai penghargaan sastra internasional.'],
        ['id' => 5, 'name' => 'Jane Austen', 'photo' => 'jane_austen.jpg', 'bio' => 'Jane Austen adalah seorang penulis asal Inggris yang terkenal dengan novel-novelnya yang menggambarkan kehidupan masyarakat Inggris pada abad ke-19. Karyanya yang paling terkenal termasuk "Pride and Prejudice", "Sense and Sensibility", dan "Emma". Austen dikenal karena gaya penulisannya yang tajam, karakter yang kuat, dan kritik sosial yang halus. Karyanya telah mendapatkan banyak penghargaan dan tetap populer hingga saat ini.'],
    ];

    public function getAuthors()
    {
        return $this->authors;
    }
}
