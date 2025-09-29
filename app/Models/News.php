<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'category',
        'featured_image',
        'status',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Relationship dengan User (author)
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Generate slug dari title
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    /**
     * Scope untuk published news
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope untuk draft news
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope untuk filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope untuk filter by author
     */
    public function scopeByAuthor($query, $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    /**
     * Get excerpt atau potong content jika excerpt kosong
     */
    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return Str::limit(strip_tags($this->content), 150);
    }

    /**
     * Check if user can edit this news
     */
    public function canEdit($user)
    {
        // Return false if user is null (not authenticated)
        if (!$user) {
            return false;
        }

        // Admin bisa edit semua
        if ($user->isAdmin()) {
            return true;
        }

        // Editor bisa edit berita sendiri
        if ($user->hasRole('editor') && $this->author_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Check if user can delete this news
     */
    public function canDelete($user)
    {
        // Return false if user is null (not authenticated)
        if (!$user) {
            return false;
        }

        // Hanya admin yang bisa delete
        return $user->isAdmin();
    }

    /**
     * Relationship dengan NewsLike
     */
    public function likes()
    {
        return $this->hasMany(NewsLike::class);
    }

    /**
     * Get likes count for this news
     */
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    /**
     * Check if user has liked this news
     */
    public function isLikedByUser($user)
    {
        if (!$user) {
            return false;
        }

        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
