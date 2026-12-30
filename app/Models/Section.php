<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use Sortable;

    protected $fillable = ['title', 'subtitle', 'body', 'image', 'icon', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
