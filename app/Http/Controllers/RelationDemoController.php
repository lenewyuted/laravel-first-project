<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleDetail;
use Illuminate\Http\Request;

class RelationDemoController extends Controller
{
    public function oneToOne()
    {
        $articles = Article::with('detail')->get();
        $details = ArticleDetail::with('article')->get();

        // echo json_encode($details, JSON_PRETTY_PRINT);
        // exit;

        return view('relation.one-to-one', [
            'articles' => $articles,
            'details'=> $details,
        ]);
    }
    //
}
