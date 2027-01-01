<?php

namespace App\Http\Controllers;

use App\Models\ArticleDetail;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Requests\StoreArticleDetailRequest;
use App\Http\Requests\UpdateArticleDetailRequest;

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
        $details = Article::all();
        return view('article_detail.create', [
            'details' => $details,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleDetailRequest $request)
    {
        ArticleDetail::create($request->validated());

        return redirect()->route('article-detail.index')->with('message', "Berhasil menambahkan detail artikel");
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
        $detail = ArticleDetail::find($id);

        return view('article_detail.edit', [
            'detail' => $detail,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleDetailRequest $request, string $id)
    {
        $validatedRequest = $request->validated();
        ArticleDetail::where('id', $id)->update($validatedRequest);

        return redirect()->route('article-detail.index')->with('message', "Berhasil mengubah detail artikel");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ArticleDetail::find($id)->delete();

        return redirect()->route('article-detail.index')->with('message', "Berhasil mengubah detail artikel");
    }
}
