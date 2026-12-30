<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Article;

class ArticleDetail extends Model
{
    protected $table = 'article_details';

    protected $fillable = [
        'article_id',
        'reading_time_minutes',
        'views_count',
        'source_url',
    ];

    public function article()//: BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_id', 'id');
    }
}
