<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Button extends Model
{
    use Sortable;

    protected $fillable = ['label', 'url', 'is_active', 'new_tab'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'new_tab' => 'boolean'];
    }
}
