<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambah Article Detail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 px-[40px] text-[#1f2421] antialiased">
    <div class="mx-auto w-full">
        {{-- Header --}}
        <header
            class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#e6e4dc] pb-5">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Tambah Article Detail</h1>
                <p class="mt-1 text-sm text-[#68706a]">
                    Isi informasi detail untuk dihubungkan ke artikel (<code>article_details</code>).
                </p>
            </div>
            <a href="{{  route('article-detail.index')  }}"
                class="rounded-full border border-[#e6e4dc] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#faf9f5]">
                &larr; Kembali ke Daftar
            </a>
        </header>

        {{-- Alert Error Validasi --}}
        {{-- @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-1.5 font-semibold">Periksa kembali input Anda:</p>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}


        @if (session()->has('message'))
            <div role="alert"
                class="mb-7 rounded-lg border border-[#1c5243] bg-[#eaffe5] px-5 py-2 text-center text-sm font-medium text-[#1c5243]}">
                {{ session()->get('message') }}
            </div>
        @endif

        {{-- Form Create --}}
        <div class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('article-detail.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Pilih Artikel (Relasi One to One) --}}
                <div>
                    <label for="article_id" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Artikel <span class="text-red-600">*</span>
                    </label>
                    <select id="article_id" name="article_id" 
                        class="w-full rounded-xl border border-[#dcd9cf] bg-[#faf9f5] px-3.5 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:bg-white focus:outline-none">
                        <option value="">-- Pilih Artikel --</option>
                        @foreach ($articles ?? [] as $article)
                            <option value="{{ $article->id }}" {{ old('article_id') == $article->id ? 'selected' : '' }}>
                                {{ $article->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-[#68706a]">
                        Pastikan artikel belum memiliki detail agar relasi 1-ke-1 (<code>unique</code>) terpenuhi.
                    </p>
                    @error ('article_id')
                        <p class="text-red-500 pt-2 text-[14px]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Waktu Baca & Jumlah Views --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="reading_time_minutes" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Waktu Baca (menit) <span class="text-red-600">*</span>
                        </label>
                        <input type="number" id="reading_time_minutes" name="reading_time_minutes" min="1"
                            value="{{ old('reading_time_minutes') }}" placeholder="Contoh: 5" 
                            class="w-full rounded-xl border border-[#dcd9cf] bg-[#faf9f5] px-3.5 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:bg-white focus:outline-none" />
                    </div>

                    <div>
                        <label for="views_count" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Jumlah Views
                        </label>
                        <input type="number" id="views_count" name="views_count" min="0"
                            value="{{ old('views_count', 0) }}" placeholder="Contoh: 120"
                            class="w-full rounded-xl border border-[#dcd9cf] bg-[#faf9f5] px-3.5 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:bg-white focus:outline-none" />
                    </div>
                    @error ('reading_time_minutes')
                        <p class="text-red-500 pt-2 text-[14px]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Source URL --}}
                <div>
                    <label for="source_url" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        URL Sumber (Opsional)
                    </label>
                    <input type="url" id="source_url" name="source_url" value="{{ old('source_url') }}"
                        placeholder="https://contoh.com/referensi-artikel"
                        class="w-full rounded-xl border border-[#dcd9cf] bg-[#faf9f5] px-3.5 py-2.5 text-sm text-[#1f2421] transition focus:border-[#2f5d50] focus:bg-white focus:outline-none" />
                    @error ('source_url')
                        <p class="text-red-500 pt-2 text-[14px]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex items-center justify-end gap-3 border-t border-[#f0eee6] pt-5">
                    <a href="{{  route('article-detail.index')  }}"
                        class="rounded-xl border border-[#e6e4dc] bg-white px-4 py-2.5 text-sm font-medium text-[#68706a] transition hover:bg-[#faf9f5] hover:text-[#1f2421]">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-[#2f5d50] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#254b40]">
                        Simpan Detail
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>