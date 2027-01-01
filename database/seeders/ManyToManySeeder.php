<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ManyToManySeeder extends Seeder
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
                    'title' => 'Mengenal Relasi Many to Many',
                    'description' => 'Satu artikel bisa memiliki banyak tag, dan satu tag bisa digunakan oleh banyak artikel melalui tabel pivot.',
                ],
            ];

            foreach ($sampleArticles as $data) {
                Article::create($data);
            }
        }

        $tagNames = ['Laravel', 'Eloquent', 'PHP', 'Database'];

        $tags = collect($tagNames)->mapWithKeys(function ($name) {
            $tag = Tag::firstOrCreate(['name' => $name]);

            return [$name => $tag->id];
        });

        $tagAssignments = [
            [$tags['Laravel'], $tags['PHP']],
            [$tags['Laravel'], $tags['Eloquent'], $tags['Database']],
            [$tags['Eloquent'], $tags['Database'], $tags['PHP']],
        ];

        $articles = Article::orderBy('id')->get();

        foreach ($articles as $index => $article) {
            $ids = $tagAssignments[$index % count($tagAssignments)];
            $article->tags()->syncWithoutDetaching($ids);
        }
    }
}
