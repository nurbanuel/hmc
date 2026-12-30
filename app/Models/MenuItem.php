<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use Sortable;

    protected $fillable = ['label', 'url', 'location', 'sort_order', 'is_active', 'new_tab'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'new_tab' => 'boolean'];
    }
}
