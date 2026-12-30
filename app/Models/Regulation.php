<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Regulation extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'reference_no', 'published_at', 'summary', 'content', 'is_active'];

    protected function casts(): array
    {
        return ['published_at' => 'date', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->latest('published_at');
    }

    public function scopeSearch(Builder $query, string $term, string $category): Builder
    {
        return $query
            ->when($term !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('title', 'like', "%{$term}%")
                ->orWhere('summary', 'like', "%{$term}%")
                ->orWhere('reference_no', 'like', "%{$term}%")))
            ->when($category !== '', fn (Builder $q) => $q->where('category', $category));
    }
}
