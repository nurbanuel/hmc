<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'content', 'image', 'published_at', 'is_featured', 'is_active'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('published_at', '<=', now())->latest('published_at');
    }
}
