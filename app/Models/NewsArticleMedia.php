<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsArticleMedia extends Model
{
    protected $table = 'news_article_media';

    protected $fillable = [
        'news_article_id',
        'kind',
        'title',
        'url_or_path',
        'sort_order',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(NewsArticle::class, 'news_article_id');
    }
}
