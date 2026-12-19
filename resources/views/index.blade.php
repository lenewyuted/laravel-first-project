<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Catatan</title>
    <style>
        :root {
            --bg: #f6f5f0;
            --surface: #ffffff;
            --text: #1f2421;
            --muted: #68706a;
            --accent: #2f5d50;
            --accent-soft: #e6efec;
            --border: #e6e4dc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            padding: 32px 16px;
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        .brand h1 {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand p {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .btn {
            display: inline-block;
            background-color: var(--accent);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 999px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .btn:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .grid {
            display: grid;
            gap: 16px;
        }

        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 6px 20px rgba(31, 36, 33, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(31, 36, 33, 0.07);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .tag {
            background-color: var(--accent-soft);
            color: var(--accent);
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .card h2 {
            font-size: 1.15rem;
            margin-bottom: 6px;
            letter-spacing: -0.01em;
        }

        .card p {
            color: var(--muted);
            font-size: 0.95rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="brand">
                <h1>Catatan Harian</h1>
                <p>Kumpulan ide, bacaan, dan hal kecil yang menarik.</p>
            </div>
            <a href="{{ route('article.create') }}" class="btn">+ Buat Baru</a>
        </header>

        <main class="grid">
            @foreach ($articles as $article)
                <article class="card">
                    <div class="card-top">
                        <span class="tag">{{ $article['label'] }}</span>
                        <span>{{ $article['date'] }}</span>
                    </div>
                    <h2>{{ $article['title'] }}</h2>
                    <p>{{ $article['description'] }}</p>
                    <a href="{{ route('article.edit', ['id' => $article['id']]) }}" class="btn">Edit</a>
                </article>
            @endforeach



            {{-- <article class="card">
        <div class="card-top">
          <span class="tag">Belajar</span>
          <span>19 Des 2026</span>
        </div>
        <h2>Alur Request di Laravel</h2>
        <p>Dari URL di browser masuk ke web.php, diarahkan ke Controller, mengambil data lewat Model, lalu tampil lewat Blade.</p>
      </article>

      <article class="card">
        <div class="card-top">
          <span class="tag">Desain</span>
          <span>18 Des 2026</span>
        </div>
        <h2>Prinsip Ruang Kosong yang Nyaman</h2>
        <p>Jarak antar-elemen dan kontras yang lembut membantu mata fokus tanpa terasa penuh.</p>
      </article> --}}
        </main>
    </div>
</body>

</html>
