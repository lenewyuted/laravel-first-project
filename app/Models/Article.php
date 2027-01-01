<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ArticleDetail;
use App\Models\Comment;

class Article extends Model
{
    protected $table = "articles";
    protected $fillable = [
        "label",
        "title",
        "date",
        "description"
    ];

    public function detail()
    {
        return $this->hasOne(ArticleDetail::class, 'article_id', 'id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id', 'id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'article_tag', 'article_id', 'tag_id')->withTimestamps();
    }
}
