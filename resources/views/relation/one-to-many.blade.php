<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Demo Relasi One to Many (hasMany / belongsTo)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <span class="inline-block rounded-full bg-[#e6efec] px-3 py-1 text-xs font-semibold text-[#2f5d50]">
                    Fase 2 · Eloquent Relationship
                </span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">One to Many (hasMany &amp; belongsTo)</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">
                    Simulasi relasi 1-ke-banyak antara tabel <code>articles</code> dan <code>comments</code>.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('relation.one-to-one') }}"
                    class="inline-block rounded-full border border-[#2f5d50] px-4 py-2 text-sm font-semibold text-[#2f5d50] transition hover:bg-[#e6efec]">
                    One to One
                </a>
                <a href="{{ route('article.index') }}"
                    class="inline-block rounded-full bg-[#2f5d50] px-5 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#254b40]">
                    &larr; Kembali ke Catatan
                </a>
            </div>
        </header>

        {{-- Bagian 1: Article -> comments (hasMany) --}}
        <section class="mb-10">
            <div class="mb-4">
                <h2 class="text-xl font-bold tracking-tight">1. Arah <code>hasMany</code>: Article &rarr; comments</h2>
                <p class="text-sm text-[#68706a]">
                    Satu artikel memiliki banyak komentar melalui <code>$article-&gt;comments</code> dengan eager
                    loading
                    <code>Article::with(['comments'])-&gt;get()</code>.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                @forelse ($articles as $article)
                    <article
                        class="flex flex-col justify-between rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div>
                            <div class="mb-3 flex items-center justify-between gap-2 text-xs text-[#68706a]">
                                <span class="rounded-full bg-[#e6efec] px-3 py-1 font-semibold text-[#2f5d50]">
                                    {{ $article->label }}
                                </span>
                                <span>{{ $article->date }}</span>
                            </div>

                            <h3 class="mb-2 text-lg font-bold tracking-tight text-[#1f2421]">
                                {{ $article->title }}
                            </h3>

                            <p class="text-sm leading-relaxed text-[#68706a]">
                                {{ $article->description }}
                            </p>
                        </div>

                        <div class="mt-5 rounded-xl border border-[#f0eee6] bg-[#faf9f5] p-4">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-[#2f5d50]">
                                $article-&gt;comments ({{ $article->comments->count() }})
                            </p>

                            <ul class="space-y-2.5 text-xs">
                                @forelse ($article->comments as $comment)
                                    <li class="rounded-lg border border-[#e6e4dc] bg-white p-3">
                                        <p class="font-semibold text-[#1f2421]">{{ $comment->author_name }}</p>
                                        <p class="mt-1 leading-relaxed text-[#68706a]">{{ $comment->body }}</p>
                                    </li>
                                @empty
                                    <li class="text-[#68706a]">Belum ada komentar.</li>
                                @endforelse
                            </ul>
                        </div>
                    </article>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-[#e6e4dc] bg-white p-8 text-center text-sm text-[#68706a]">
                        Belum ada artikel. Jalankan <code>php artisan db:seed --class=OneToManySeeder</code>.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Bagian 2: Comment -> article (belongsTo) --}}
        <section class="mb-10">
            <div class="mb-4">
                <h2 class="text-xl font-bold tracking-tight">2. Arah <code>belongsTo</code>: Comment &rarr; article</h2>
                <p class="text-sm text-[#68706a]">
                    Setiap komentar mengetahui artikel induknya melalui <code>$comment-&gt;article-&gt;title</code>.
                </p>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-[#e6e4dc] bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b border-[#e6e4dc] bg-[#faf9f5] text-xs uppercase tracking-wide text-[#68706a]">
                        <tr>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">article_id (FK)</th>
                            <th class="px-5 py-3">Judul Artikel ($comment-&gt;article-&gt;title)</th>
                            <th class="px-5 py-3">Komentator</th>
                            <th class="px-5 py-3">Isi Komentar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0eee6]">
                        @forelse ($comments as $comment)
                            <tr class="hover:bg-[#faf9f5]">
                                <td class="px-5 py-3 font-medium">#{{ $comment->id }}</td>
                                <td class="px-5 py-3">{{ $comment->article_id }}</td>
                                <td class="px-5 py-3 font-semibold text-[#2f5d50]">
                                    {{ $comment->article?->title ?? '-' }}
                                </td>
                                <td class="px-5 py-3 font-medium">{{ $comment->author_name }}</td>
                                <td class="px-5 py-3 text-[#68706a]">{{ $comment->body }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-[#68706a]">
                                    Belum ada data di tabel <code>comments</code>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Ringkasan kode relasi untuk screen record --}}
        <section class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm">
            <h2 class="mb-3 text-base font-bold tracking-tight">Potongan Kode Relasi (Ringkasan)</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="mb-1 text-xs font-semibold text-[#68706a]">app/Models/Article.php</p>
                    <pre class="overflow-x-auto rounded-xl bg-[#1f2421] p-4 text-xs text-[#f6f5f0]"><code>public function comments()
{
    return $this-&gt;hasMany(Comment::class, 'article_id', 'id');
}</code></pre>
                </div>
                <div>
                    <p class="mb-1 text-xs font-semibold text-[#68706a]">app/Models/Comment.php</p>
                    <pre class="overflow-x-auto rounded-xl bg-[#1f2421] p-4 text-xs text-[#f6f5f0]"><code>public function article()
{
    return $this-&gt;belongsTo(Article::class, 'article_id', 'id');
}</code></pre>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
