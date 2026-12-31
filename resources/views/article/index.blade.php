<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Catatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Catatan Harian</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">Kumpulan ide, bacaan, dan hal kecil yang menarik.</p>
            </div>
            <div>
                <a href="{{ route('article.create') }}"
                    class="inline-block rounded-full bg-[#2f5d50] px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#254b40]">
                    + Buat Baru
                </a>
            </div>
        </header>

        @if (session()->has('message'))
            <div role="alert"
                class="mb-7 rounded-lg border border-[#1c5243] bg-[#eaffe5] px-5 py-2 text-center text-sm font-medium text-[#1c5243]}">
                {{ session()->get('message') }}
            </div>
        @endif

        <main class="grid grid-cols-1 gap-5 md:grid-cols-3">
            @forelse ($articles as $article)
                <article
                    class="grid grid-rows-[1fr_auto] rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div>
                        <div class="mb-3 grid grid-cols-[1fr_auto] items-center gap-2 text-xs text-[#68706a]">
                            <span class="w-fit rounded-full bg-[#e6efec] px-3 py-1 font-semibold text-[#2f5d50]">
                                {{ $article->label }}
                            </span>
                            <span>{{ $article->date }}</span>
                        </div>

                        <h2 class="mb-2 text-lg font-bold tracking-tight text-[#1f2421]">
                            {{ $article->title }}
                        </h2>

                        <p class="text-sm leading-relaxed text-[#68706a]">
                            {{ $article->description }}
                        </p>
                    </div>

                    <div class="mt-5 border-t border-[#f0eee6] pt-4 flex items-center justify-end gap-2">
                        <a href="{{ route('article.edit', ['id' => $article->id]) }}"
                            class="inline-block rounded-full bg-[#2f5d50] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#254b40]">
                            Edit
                        </a>
                        <form action="{{ route('article.destroy', ['id' => $article->id]) }}" method="POST"
                            onclick="return confirm('Apakah yakin ingin menghapus data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-block cursor-pointer rounded-full bg-red-600 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div
                    class="col-span-full rounded-2xl border border-[#e6e4dc] bg-white p-8 text-center text-sm text-[#68706a] font-semibold px-[40px]">
                    Belum ada catatan yang tersimpan.
                </div>
            @endforelse
        </main>
    </div>
</body>

</html>
