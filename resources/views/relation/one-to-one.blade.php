<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Demo Relasi One to One (hasOne / belongsTo)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <span class="inline-block rounded-full bg-[#e6efec] px-3 py-1 text-xs font-semibold text-[#2f5d50]">
                    Fase 1 · Eloquent Relationship
                </span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">One to One (hasOne &amp; belongsTo)</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">
                    Simulasi relasi 1-ke-1 antara tabel <code>articles</code> dan <code>article_details</code>.
                </p>
            </div>
            <div>
                <a href="{{ route('article.index') }}"
                    class="inline-block rounded-full bg-[#2f5d50] px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#254b40]">
                    &larr; Kembali ke Catatan
                </a>
            </div>
        </header>

        {{-- Bagian 1: Arah hasOne --}}
        <section class="mb-10">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-xl font-bold tracking-tight">1. Arah <code>hasOne</code>: Article &rarr; detail</h2>
                    <p class="text-sm text-[#68706a]">
                        Mengambil data detail melalui <code>$article-&gt;detail</code> dengan eager loading
                        <code>Article::with('detail')-&gt;get()</code>.
                    </p>
                </div>
            </div>
            {{-- PARENT -> CHILDREN --}}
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

                        <div class="mt-5 rounded-xl border border-[#f0eee6] bg-[#faf9f5] p-4 text-xs">
                            <p class="mb-2 font-semibold uppercase tracking-wide text-[#2f5d50]">
                                $article-&gt;detail (article_details)
                            </p>
                            @if ($article->detail)
                                <dl class="space-y-1.5 text-[#1f2421]">
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-[#68706a]">Waktu Baca</dt>
                                        <dd class="font-semibold">{{ $article->detail->reading_time_minutes }} menit
                                        </dd>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-[#68706a]">Jumlah Views</dt>
                                        <dd class="font-semibold">{{ number_format($article->detail->views_counts) }}
                                        </dd>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-[#68706a]">Sumber</dt>
                                        <dd class="truncate">
                                            @if ($article->detail->source_url)
                                                <a href="{{ $article->detail->source_url }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="font-medium text-[#2f5d50] underline hover:text-[#254b40]">
                                                    Buka Link
                                                </a>
                                            @else
                                                <span class="text-[#68706a]">-</span>
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            @else
                                <p class="text-[#68706a]">Belum ada detail untuk artikel ini.</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-[#e6e4dc] bg-white p-8 text-center text-sm text-[#68706a]">
                        Belum ada artikel. Jalankan <code>php artisan db:seed --class=OneToOneSeeder</code>.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Bagian 2: Arah belongsTo (CHILDREN -> PARENT) --}}
        <section class="mb-10">
            <div class="mb-4">
                <h2 class="text-xl font-bold tracking-tight">2. Arah <code>belongsTo</code>: ArticleDetail &rarr;
                    article</h2>
                <p class="text-sm text-[#68706a]">
                    Mengambil artikel induk dari detail melalui <code>$detail-&gt;article-&gt;title</code> dengan
                    <code>ArticleDetail::with('article')-&gt;get()</code>.
                </p>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-[#e6e4dc] bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b border-[#e6e4dc] bg-[#faf9f5] text-xs uppercase tracking-wide text-[#68706a]">
                        <tr>
                            <th class="px-5 py-3">Detail ID</th>
                            <th class="px-5 py-3">article_id (FK Unique)</th>
                            <th class="px-5 py-3">Judul Artikel ($detail-&gt;article-&gt;title)</th>
                            <th class="px-5 py-3">Waktu Baca</th>
                            <th class="px-5 py-3">Views</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0eee6]">
                        @forelse ($details as $detail)
                            <tr class="hover:bg-[#faf9f5]">
                                <td class="px-5 py-3 font-medium">#{{ $detail->id }}</td>
                                <td class="px-5 py-3">{{ $detail->article_id }}</td>
                                <td class="px-5 py-3 font-semibold text-[#2f5d50]">
                                    {{ $detail->article?->title ?? '-' }}
                                </td>
                                <td class="px-5 py-3">{{ $detail->reading_time_minutes }} menit</td>
                                <td class="px-5 py-3">{{ number_format($detail->views_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-[#68706a]">
                                    Belum ada data di tabel <code>article_details</code>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>

</html>
