<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buat Catatan Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <!-- Header -->
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Buat Catatan Baru</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">Tulis ide, catatan belajar, atau ringkasan singkat.
                </p>
            </div>
            <div>
                <a href="{{ route('article.index') }}"
                    class="inline-block rounded-full border border-[#dcd9ce] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#efede6]">
                    ← Kembali
                </a>
            </div>
        </header>

       @if (session()->has('message'))
            <div role="alert"
                class="mb-7 rounded-lg border border-[#1c5243] bg-[#eaffe5] px-5 py-2 text-center text-sm font-medium text-[#1c5243]}">
                {{ session()->get('message') }}
            </div>
        @endif

        <!-- Form Card -->
        <main class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('article.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="title" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Judul
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}"
                        placeholder="Contoh: Catatan Router & Controller Laravel"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                         />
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
                        <option value="">Pilih Kategori</option>
                        <option value="Belajar" @selected(old('label') === 'Belajar')>Belajar</option>
                        <option value="Desain" @selected(old('label') === 'Desain')>Desain</option>
                        <option value="Catatan" @selected(old('label') === 'Catatan')>Catatan</option>
                    </select>
                    @error('label')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Tanggal
                    </label>
                    <input id="date" name="date" type="date" value="{{ old('date') }}"
                        placeholder="Contoh: Catatan Router & Controller Laravel"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                         />
                    @error('date')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Isi Catatan
                    </label>
                    <textarea id="description" name="description" rows="6" placeholder="Tulis isi catatan di sini..."
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm leading-relaxed text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 text-right">
                    <a href="{{ route('article.index') }}"
                        class="mr-3 inline-block rounded-full px-4 py-2.5 text-sm font-medium text-[#68706a] transition hover:text-[#1f2421]">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-block rounded-full bg-[#2f5d50] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>

</html>
