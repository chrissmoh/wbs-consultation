<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationSchedule extends Model
{
    protected $fillable = [
        'consultation_request_id',
        'consultation_slot_id',
        'consultant_name',
        'meeting_link',
        'status',
        'session_notes',
        'outcome',
        'scheduled_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function consultationRequest(): BelongsTo
    {
        return $this->belongsTo(ConsultationRequest::class);
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(ConsultationSlot::class, 'consultation_slot_id');
    }

    public function scheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'scheduled'  => 'badge-primary',
            'completed'  => 'badge-success',
            'cancelled'  => 'badge-danger',
            'no_show'    => 'badge-dark',
            default      => 'badge-secondary',
        };
    }
}
