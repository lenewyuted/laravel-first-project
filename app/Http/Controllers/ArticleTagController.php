<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;

class ArticleTagController extends Controller
{
    public function index()
    {
        $articles = Article::with('tags')->latest()->get();

        return view('article-tag.index', [
            'articles' => $articles,
        ]);
    }

    public function create()
    {
        $tags = Tag::orderBy('name')->get();

        return view('article-tag.create', [
            'tags' => $tags,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'label' => 'required|string|max:100',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'label' => $validated['label'],
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
        ]);

        // attach() menambahkan relasi ke tabel pivot article_tag
        $article->tags()->attach($request->input('tags', []));

        return redirect()->route('article-tag.index')
            ->with('message', 'Berhasil menambahkan catatan beserta tag.');
    }

    public function show(string $id)
    {
        $article = Article::with('tags')->findOrFail($id);

        return view('article-tag.show', [
            'article' => $article,
        ]);
    }

    public function edit(string $id)
    {
        $article = Article::with('tags')->findOrFail($id);
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $article->tags->pluck('id')->toArray();

        return view('article-tag.edit', [
            'article' => $article,
            'tags' => $tags,
            'selectedTags' => $selectedTags,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'label' => 'required|string|max:100',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $article->update([
            'title' => $validated['title'],
            'label' => $validated['label'],
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
        ]);

        // sync() menyesuaikan isi tabel pivot article_tag sesuai checkbox terbaru
        $article->tags()->sync($request->input('tags', []));

        return redirect()->route('article-tag.index')
            ->with('message', 'Berhasil memperbarui catatan dan tag.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        // detach() melepas semua relasi artikel ini dari tabel pivot article_tag
        $article->tags()->detach();
        $article->delete();

        return redirect()->route('article-tag.index')
            ->with('message', 'Berhasil menghapus catatan.');
    }

    public function tags()
    {
        $tags = Tag::withCount('articles')->orderBy('name')->get();

        return view('article-tag.tags', [
            'tags' => $tags,
        ]);
    }

    public function storeTag(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
        ]);

        Tag::create([
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('article-tag.tags')
            ->with('message', 'Berhasil menambahkan tag baru.');
    }

    public function destroyTag(string $id)
    {
        $tag = Tag::findOrFail($id);
        $tag->articles()->detach();
        $tag->delete();

        return redirect()->route('article-tag.tags')
            ->with('message', 'Berhasil menghapus tag.');
    }
}
