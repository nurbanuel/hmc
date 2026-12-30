<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = ['member_id', 'title', 'description', 'status', 'progress', 'start_date', 'end_date', 'last_update'];

    protected function casts(): array
    {
        return ['status' => ProjectStatus::class, 'start_date' => 'date', 'end_date' => 'date', 'progress' => 'integer'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
