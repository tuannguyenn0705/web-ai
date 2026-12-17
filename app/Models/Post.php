<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'category_id',
        'user_id',
        'status',
        'type',
        'views_count',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    // Danh mục
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Tác giả
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Tags
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // Bình luận
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Scope: bài đã xuất bản
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    // Scope: bài nổi bật
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope: theo loại bài
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Tăng lượt xem
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Number of words in the rendered article body.
     */
    public function wordCount(): int
    {
        return str_word_count(strip_tags((string) $this->content));
    }

    /**
     * Estimated reading time in minutes (≈220 words per minute).
     */
    public function readingMinutes(): int
    {
        return max(1, (int) ceil($this->wordCount() / 220));
    }

    /**
     * Human-readable label for the post type.
     */
    public function typeLabel(): string
    {
        return match ($this->type) {
            'news' => 'News',
            'review' => 'Review',
            'tutorial' => 'Tutorial',
            default => 'Article',
        };
    }

    /**
     * Public URL of the featured image, if any.
     */
    public function featuredImageUrl(): ?string
    {
        if (! $this->featured_image) {
            return null;
        }

        return str_starts_with($this->featured_image, 'http') || str_starts_with($this->featured_image, '/')
            ? $this->featured_image
            : Storage::url($this->featured_image);
    }
}
