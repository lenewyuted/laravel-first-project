<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kelola Tag</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        <header
            class="mb-8 grid grid-cols-1 gap-4 border-b border-[#e6e4dc] pb-5 sm:grid-cols-[1fr_auto] sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Kelola Tag</h1>
                <p class="mt-1 text-sm text-[#68706a] sm:text-base">
                    Tambah atau hapus master data pada tabel <code>tags</code>.
                </p>
            </div>
            <div>
                <a href="{{ route('article-tag.index') }}"
                    class="inline-block rounded-full border border-[#dcd9ce] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#efede6]">
                    &larr; Kembali ke Catatan &amp; Tag
                </a>
            </div>
        </header>

        @if (session()->has('message'))
            <div class="mb-6 rounded-xl border border-[#2f5d50]/20 bg-[#e6efec] px-4 py-3 text-sm font-medium text-[#2f5d50]">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[360px_1fr]">
            {{-- Form Tambah Tag --}}
            <section class="h-fit rounded-2xl border border-[#e6e4dc] bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-bold tracking-tight">Tambah Tag Baru</h2>
                <form action="{{ route('article-tag.tags.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-[#1f2421]">
                            Nama Tag
                        </label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}"
                            placeholder="Contoh: Tailwind"
                            class="w-full rounded-xl border border-[#dcd9ce] bg-[#faf9f6] px-4 py-2.5 text-sm text-[#1f2421] placeholder-[#98a09a] outline-none transition focus:border-[#2f5d50] focus:bg-white focus:ring-2 focus:ring-[#2f5d50]/15"
                            required />
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="w-full cursor-pointer rounded-full bg-[#2f5d50] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                        + Simpan Tag
                    </button>
                </form>
            </section>

            {{-- Daftar Tag --}}
            <section class="overflow-x-auto rounded-2xl border border-[#e6e4dc] bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#e6e4dc] bg-[#faf9f5] text-xs uppercase tracking-wide text-[#68706a]">
                        <tr>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">Nama Tag</th>
                            <th class="px-5 py-3">Dipakai di</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0eee6]">
                        @forelse ($tags as $tag)
                            <tr class="hover:bg-[#faf9f5]">
                                <td class="px-5 py-3 font-medium">#{{ $tag->id }}</td>
                                <td class="px-5 py-3 font-semibold text-[#2f5d50]">#{{ $tag->name }}</td>
                                <td class="px-5 py-3 text-[#68706a]">{{ $tag->articles_count }} artikel</td>
                                <td class="px-5 py-3 text-right">
                                    <form action="{{ route('article-tag.tags.destroy', ['id' => $tag->id]) }}"
                                        method="POST" class="inline-block"
                                        onsubmit="return confirm('Yakin ingin menghapus tag ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer rounded-full bg-red-600 px-3.5 py-1 text-xs font-semibold text-white transition hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-[#68706a]">
                                    Belum ada tag yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </div>
</body>

</html>
