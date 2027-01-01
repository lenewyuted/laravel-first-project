<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Article Detail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        {{-- Header --}}
        <header
            class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#e6e4dc] pb-5">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Edit Article Detail</h1>
                <p class="mt-1 text-sm text-[#68706a]">
                    Perbarui data detail artikel #{{ $detail->id }}.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('article-detail.index') }}"
                    class="rounded-full border border-[#e6e4dc] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#faf9f5]">
                    &larr; Kembali ke Daftar
                </a>
            </div>
        </header>

        @if (session()->has('message'))
            <div role="alert"
                class="mb-6 rounded-xl border border-[#1c5243] bg-[#eaffe5] px-5 py-3 text-center text-sm font-medium text-[#1c5243]">
                {{ session()->get('message') }}
            </div>
        @endif

        {{-- Form Edit --}}
        <div class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm">
            <form action="{{ route('article-detail.update', $detail->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="article_id" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            ID Artikel (article_id)
                        </label>
                        <input type="text" id="article_id" name="article_id"
                            value="{{ old('article_id', $detail->article_id) }}" readonly
                            class="w-full rounded-xl border border-[#e6e4dc] bg-[#faf9f5] px-4 py-2.5 font-mono text-sm text-[#68706a]" />
                        @error('article_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Judul Artikel
                        </label>
                        <input type="text" value="{{ $detail->article?->title ?? '-' }}" readonly
                            class="w-full rounded-xl border border-[#e6e4dc] bg-[#faf9f5] px-4 py-2.5 text-sm font-semibold text-[#1f2421]" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="reading_time_minutes" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Waktu Baca (menit)
                        </label>
                        <input type="number" id="reading_time_minutes" name="reading_time_minutes" min="1"
                            value="{{ old('reading_time_minutes', $detail->reading_time_minutes) }}" required
                            class="w-full rounded-xl border border-[#e6e4dc] bg-white px-4 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:outline-none" />
                        @error('reading_time_minutes')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="views_count" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Views
                        </label>
                        <input type="number" id="views_count" name="views_count" min="0"
                            value="{{ old('views_count', $detail->views_count ?? $detail->views_counts ?? 0) }}"
                            class="w-full rounded-xl border border-[#e6e4dc] bg-white px-4 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:outline-none" />
                        @error('views_count')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="source_url" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        URL Sumber
                    </label>
                    <input type="url" id="source_url" name="source_url"
                        value="{{ old('source_url', $detail->source_url) }}" placeholder="https://contoh.com"
                        class="w-full rounded-xl border border-[#e6e4dc] bg-white px-4 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:outline-none" />
                    @error('source_url')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-[#e6e4dc] pt-5">
                    <a href="{{ route('article-detail.index') }}"
                        class="rounded-full border border-[#e6e4dc] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#faf9f5]">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-full bg-[#2f5d50] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>