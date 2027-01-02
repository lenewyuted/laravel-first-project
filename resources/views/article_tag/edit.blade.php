<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Catatan &amp; Tag</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Edit Catatan</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">
                    Perbarui isi catatan dan daftar tag (relasi <code>sync</code>).
                </p>
            </div>
            <div>
                <a href="{{ route('article-tag.index') }}"
                    class="inline-block rounded-full border border-[#dcd9ce] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#efede6]">
                    &larr; Kembali
                </a>
            </div>
        </header>

        <main class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('article-tag.update', ['id' => $article->id]) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Judul
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        required />
                    @error('title')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="label" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Kategori
                    </label>
                    <select id="label" name="label"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15">
                        <option value="Belajar" @selected(old('label', $article->label) === 'Belajar')>Belajar</option>
                        <option value="Desain" @selected(old('label', $article->label) === 'Desain')>Desain</option>
                        <option value="Catatan" @selected(old('label', $article->label) === 'Catatan')>Catatan</option>
                        @if (!in_array($article->label, ['Belajar', 'Desain', 'Catatan']))
                            <option value="{{ $article->label }}" @selected(old('label', $article->label) === $article->label)>
                                {{ $article->label }}
                            </option>
                        @endif
                    </select>
                    @error('label')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Tanggal
                    </label>
                    <input id="date" name="date" type="date" value="{{ old('date', $article->date) }}"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        required />
                    @error('date')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Isi Catatan
                    </label>
                    <textarea id="description" name="description" rows="5"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm leading-relaxed text-[#1f2421] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        required>{{ old('description', $article->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <span class="block text-sm font-semibold text-[#1f2421]">
                            Pilih Tag (boleh lebih dari satu)
                        </span>
                        <a href="{{ route('article-tag.tags') }}"
                            class="text-xs font-semibold text-[#2f5d50] hover:underline">
                            + Tambah Tag Baru
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                        @forelse ($tags as $tag)
                            <label
                                class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-3.5 py-2.5 text-sm transition hover:border-[#2f5d50]">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    class="h-4 w-4 rounded accent-[#2f5d50]"
                                    @checked(in_array($tag->id, old('tags', $selectedTags))) />
                                <span class="font-medium text-[#1f2421]">#{{ $tag->name }}</span>
                            </label>
                        @empty
                            <p class="col-span-full text-xs text-[#68706a]">
                                Belum ada tag tersedia.
                            </p>
                        @endforelse
                    </div>
                    @error('tags')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                    @error('tags.*')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 text-right">
                    <a href="{{ route('article-tag.index') }}"
                        class="mr-3 inline-block rounded-full px-4 py-2.5 text-sm font-medium text-[#68706a] transition hover:text-[#1f2421]">
                        Batal
                    </a>
                    <button type="submit"
                        class="cursor-pointer rounded-full bg-[#2f5d50] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>

</html>
