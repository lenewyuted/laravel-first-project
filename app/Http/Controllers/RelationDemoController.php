<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleDetail;
use App\Models\Comment;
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
            'details' => $details,
        ]);
    }


    public function oneToMany()
    {
        $articles = Article::with('comments')->get();
        //return response()->json($articles, 200, [], JSON_PRETTY_PRINT);
        $comments = Comment::with('article')->latest()->get();
        //return response()->json($comments, 200, [], JSON_PRETTY_PRINT);

        return view('relation.one-to-many', [
            'articles' => $articles,
            'comments' => $comments,
        ]);
    }
}
