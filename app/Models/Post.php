<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'title', 'slug', 'excerpt', 'body', 'cover', 'tags', 'ingredients', 'steps', 'prep_minutes', 'cook_minutes', 'servings', 'author_id', 'status', 'featured', 'published_at'])]
class Post extends Model
{
    protected function casts(): array
    {
        return [
            'tags' => 'array', 'ingredients' => 'array', 'steps' => 'array',
            'featured' => 'boolean', 'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function isRecipe(): bool
    {
        return $this->type === 'recipe';
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'recipe' => 'دستور پخت',
            'announcement' => 'اطلاعیه',
            default => 'مقاله',
        };
    }

    public function coverUrl(): string
    {
        return media_url($this->cover, 'images/post.svg');
    }

    public function url(): string
    {
        return route('posts.show', $this);
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }
}
