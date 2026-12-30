<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['full_name', 'email', 'phone', 'subject', 'message', 'is_read', 'kvkk_accepted_at'];

    protected function casts(): array
    {
        return ['is_read' => 'boolean', 'kvkk_accepted_at' => 'datetime'];
    }
}
