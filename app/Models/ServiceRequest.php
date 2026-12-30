<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    protected $fillable = ['full_name', 'institution', 'job_title', 'email', 'phone', 'service_id', 'subject', 'message', 'status', 'is_read', 'kvkk_accepted_at'];

    protected function casts(): array
    {
        return ['status' => RequestStatus::class, 'is_read' => 'boolean', 'kvkk_accepted_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
