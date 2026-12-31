<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Article Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f5f0] py-8 text-[#1f2421] antialiased">
    <div class="w-full px-[40px]">
        {{-- Header --}}
        <header
            class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#e6e4dc] pb-5">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Article Details</h1>
                <p class="mt-1 text-sm text-[#68706a]">
                    Daftar data detail artikel (<code>article_details</code>).
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('article-detail.index') }}"
                    class="rounded-full border border-[#e6e4dc] bg-white px-4 py-2 text-sm font-medium text-[#1f2421] transition hover:bg-[#faf9f5]">
                    &larr; Kembali ke Artikel
                </a>
                <a href="{{ route('article-detail.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#2f5d50] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#254b40]">
                    <span>+</span> Tambah Detail
                </a>
            </div>
        </header>

        {{-- Tabel Article Details --}}
        <div class="overflow-x-auto rounded-2xl border border-[#e6e4dc] bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead
                    class="border-b border-[#e6e4dc] bg-[#faf9f5] text-xs uppercase tracking-wide text-[#68706a]">
                    <tr>
                        <th class="w-14 px-5 py-3 text-center">No</th>
                        <th class="px-5 py-3">Detail ID</th>
                        <th class="px-5 py-3">article_id</th>
                        <th class="px-5 py-3">Judul Artikel</th>
                        <th class="px-5 py-3 text-center">Waktu Baca</th>
                        <th class="px-5 py-3 text-right">Views</th>
                        <th class="px-5 py-3 text-center">Sumber</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0eee6]">
                    @forelse ($details as $index => $detail)
                        <tr class="transition hover:bg-[#faf9f5]">
                            <td class="px-5 py-3.5 text-center font-medium text-[#68706a]">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-5 py-3.5 font-medium text-[#68706a]">
                                #{{ $detail->id }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#68706a]">
                                {{ $detail->article_id }}
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#1f2421]">
                                {{ $detail->article?->title ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                {{ $detail->reading_time_minutes }} menit
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                {{ number_format($detail->views_count ?? $detail->views_counts ?? 0) }}
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                @if ($detail->source_url)
                                    <a href="{{ $detail->source_url }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-block rounded-md bg-[#e6efec] px-2.5 py-1 text-xs font-medium text-[#2f5d50] hover:bg-[#d5e4df]">
                                        Buka Link &nearr;
                                    </a>
                                @else
                                    <span class="text-[#9ca39e]">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="#"
                                        class="rounded-md border border-[#e6e4dc] bg-white px-2.5 py-1 text-xs font-medium text-[#1f2421] transition hover:bg-[#f0eee6]">
                                        Detail
                                    </a>
                                    <a href="#"
                                        class="rounded-md border border-[#cbd5d1] bg-[#e6efec] px-2.5 py-1 text-xs font-medium text-[#2f5d50] transition hover:bg-[#d5e4df]">
                                        Edit
                                    </a>
                                    <form action="#" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data detail ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-[#68706a]">
                                Belum ada data di tabel <code>article_details</code>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>