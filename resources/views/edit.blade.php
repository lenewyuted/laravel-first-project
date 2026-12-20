<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Catatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <!-- Header -->
        <header class="mb-7 flex items-center justify-between gap-4 border-b border-[#e6e4dc] pb-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Edit Catatan</h1>
                <p class="text-sm text-[#68706a]">Perbarui judul, kategori, atau isi catatan yang sudah ada.</p>
            </div>
            <a href="{{ route('article.index') }}"
                class="rounded-full border border-[#dcd9ce] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#efede6]">
                ← Kembali
            </a>
        </header>

        <!-- Form Card -->
        <main class="rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm sm:p-7">
            <form action="#" method="POST" class="space-y-5">
                <div>
                    <label for="title" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Judul
                    </label>
                    <input id="title" name="title" type="text" value="Alur Request di Laravel"
                        placeholder="Masukkan judul catatan"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        required />
                </div>

                <div>
                    <label for="tag" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Kategori
                    </label>
                    <select id="tag" name="tag"
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15">
                        <option value="Belajar" selected>Belajar</option>
                        <option value="Desain">Desain</option>
                        <option value="Catatan">Catatan</option>
                    </select>
                </div>

                <div>
                    <label for="body" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                        Isi Catatan
                    </label>
                    <textarea id="body" name="body" rows="6" placeholder="Tulis isi catatan di sini..."
                        class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm leading-relaxed text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                        required>Dari URL di browser masuk ke web.php, diarahkan ke Controller, mengambil data lewat Model, lalu tampil lewat Blade.</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="#"
                        class="rounded-full px-4 py-2.5 text-sm font-medium text-[#68706a] transition hover:text-[#1f2421]">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-full bg-[#2f5d50] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>

</html>
