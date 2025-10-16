<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLike extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_news_like';

    protected $fillable = [
        'id_news',
        'id_user'
    ];

    /**
     * Get the news that owns the like.
     */
    public function news()
    {
        return $this->belongsTo(News::class, 'id_news', 'id_news');
    }

    /**
     * Get the user that owns the like.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
