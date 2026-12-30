<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'image', 'link', 'position', 'is_active', 'sort'])]
class Banner extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeLive($query, string $position = 'hero')
    {
        return $query->where('position', $position)->where('is_active', true)->orderBy('sort');
    }

    public function imageUrl(): string
    {
        return media_url($this->image, 'images/banner.svg');
    }
}
