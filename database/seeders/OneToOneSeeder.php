<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class OneToOneSeeder extends Seeder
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
                    'title' => 'Mengenal Relasi One to One',
                    'description' => 'Relasi hasOne dan belongsTo cocok untuk memisahkan data utama dengan metadata detail agar tabel tetap rapi.',
                ],
            ];

            foreach ($sampleArticles as $data) {
                Article::create($data);
            }
        }

        $articles = Article::all();

        foreach ($articles as $index => $article) {
            if ($article->detail()->exists()) {
                continue;
            }

            $article->detail()->create([
                'reading_time_minutes' => 3 + ($index * 2),
                'views_count' => 120 + ($index * 85),
                'source_url' => 'https://laravel.com/docs/eloquent-relationships#one-to-one',
            ]);
        }
    }
}
