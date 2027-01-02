<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $article->title }} — Detail Catatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Detail Catatan</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">
                    Menampilkan 1 catatan beserta seluruh tag yang terhubung.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('article-tag.index') }}"
                    class="inline-block rounded-full border border-[#dcd9ce] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#efede6]">
                    &larr; Kembali
                </a>
                <a href="{{ route('article-tag.edit', ['id' => $article->id]) }}"
                    class="inline-block rounded-full bg-[#2f5d50] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                    Edit Catatan
                </a>
            </div>
        </header>

        <main class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-4 flex items-center justify-between gap-2 text-xs text-[#68706a]">
                <span class="rounded-full bg-[#e6efec] px-3 py-1 font-semibold text-[#2f5d50]">
                    {{ $article->label }}
                </span>
                <span>{{ $article->date }}</span>
            </div>

            <h2 class="mb-4 text-2xl font-bold tracking-tight text-[#1f2421]">
                {{ $article->title }}
            </h2>

            <p class="whitespace-pre-line text-sm leading-relaxed text-[#68706a] sm:text-base">
                {{ $article->description }}
            </p>

            <div class="mt-6 border-t border-[#f0eee6] pt-5">
                <p class="mb-2.5 text-xs font-semibold uppercase tracking-wide text-[#2f5d50]">
                    Tag Terhubung ($article-&gt;tags)
                </p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($article->tags as $tag)
                        <span
                            class="inline-block rounded-full border border-[#2f5d50]/25 bg-[#faf9f5] px-3.5 py-1 text-xs font-semibold text-[#2f5d50]">
                            #{{ $tag->name }}
                        </span>
                    @empty
                        <span class="text-sm italic text-[#98a09a]">Belum ada tag pada catatan ini.</span>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</body>

</html>
