<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $articles = [
        //     (object) [
        //         "id" => 1,
        //         "label" => "Belajar",
        //         "date" => "19 Des 2026",
        //         "title" => "Alur Request di Laravel",
        //         "description" => "Dari URL di browser masuk ke web.php, diarahkan ke Controller, mengambil data lewat Model, lalu tampil lewat Blade.",
        //     ],

        //     (object) [
        //         "id" => 2,
        //         "label" => "Desain",
        //         "date" => "18 Des 2026",
        //         "title" => "Prinsip Ruang Kosong yang Nyaman",
        //         "description" => "Jarak antar-elemen dan kontras yang lembut membantu mata fokus tanpa terasa penuh.",
        //     ]
        // ];

        $articles = Article::all();

        return view('index', [
            "articles" => $articles
            // Laravel akan otomatis mengubah string "articles" yang ada di sisi kiri ini menjadi variabel $articles saat file Blade dirender.
            // Datanya diambil dari $articles yang ada di sisi kanan
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all();
        Article::create($input);

        return redirect()->route('article.create')->with("message", "Berhasil menyimpan data");

        // $label = $request->input("label");
        // $date = $request->input("date");
        // $title = $request->input("title");
        // $description = $request->input("description");
        // Article::create([
        //     "label" => $label,
        //     "date" => $date,
        //     "title" => $title,
        //     "description" => $description
        // ]);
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
        $article = Article::find($id);
        //$article = Article::where('id', $id)->first();

        return view('edit', [
            'article' => $article
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $inputData = $request->except(['_token', '_method']);
        Article::where('id', $id)->update($inputData);

        return redirect()->route('article.edit', ['id' => $id])->with("message", "Berhasil memperbarui data");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Article::find($id)->delete();

        return redirect()->route('article.index', ['id' => $id])->with("message", "Berhasil menghapus data");
    }
}
