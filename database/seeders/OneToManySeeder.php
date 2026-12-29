<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class OneToManySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Article::count() === 0) {
            $sampleArticles = [
                [
                    'label' => 'Belajar',
                    'date' => '2026-12-19',
                    'title' => 'Alur Request di Laravel',
                    'description' => 'Dari URL di browser masuk ke web.php, diarahkan ke Controller, mengambil data lewat Model, lalu tampil lewat Blade.',
                ],
                [
                    'label' => 'Desain',
                    'date' => '2026-12-18',
                    'title' => 'Prinsip Ruang Kosong yang Nyaman',
                    'description' => 'Jarak antar-elemen dan kontras yang lembut membantu mata fokus tanpa terasa penuh.',
                ],
                [
                    'label' => 'Database',
                    'date' => '2026-12-20',
                    'title' => 'Mengenal Relasi One to Many',
                    'description' => 'Satu artikel bisa memiliki banyak komentar menggunakan relasi hasMany dan belongsTo.',
                ],
            ];

            foreach ($sampleArticles as $data) {
                Article::create($data);
            }
        }

        $sampleComments = [
            [
                ['author_name' => 'Andi', 'body' => 'Penjelasannya runtut dan mudah dipahami!'],
                ['author_name' => 'Rina', 'body' => 'Akhirnya paham alur request dari routes ke Blade.'],
            ],
            [
                ['author_name' => 'Dewi', 'body' => 'Tips whitespace ini bikin tampilan web jadi jauh lebih bersih.'],
                ['author_name' => 'Fajar', 'body' => 'Setuju, kontras warna lembut memang lebih nyaman dibaca lama.'],
                ['author_name' => 'Nadia', 'body' => 'Boleh bahas tipografi juga di catatan berikutnya?'],
            ],
            [
                ['author_name' => 'Bagus', 'body' => 'Relasi hasMany ini sering banget dipakai di project nyata.'],
            ],
        ];

        $articles = Article::orderBy('id')->get();

        foreach ($articles as $index => $article) {
            if ($article->comments()->exists()) {
                continue;
            }

            $comments = $sampleComments[$index % count($sampleComments)];
            $article->comments()->createMany($comments);
        }
    }
}
