<?php

namespace App\Http\Controllers;

use App\Models\ArticleDetail;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Requests\StoreArticleDetailRequest;

class ArticleDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = ArticleDetail::all();
        //
        return view('article_detail.index', [
            'details' => $details,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::all();
        return view('article_detail.create', [
            'articles' => $articles,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleDetailRequest $request)
    {
        ArticleDetail::create($request->validated());

        return redirect()->route('article_detail.index')->with('message', "Berhasil menambahkan detail artikel");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
