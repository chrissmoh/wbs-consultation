<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationSlot extends Model
{
    protected $fillable = [
        'slot_date',
        'start_time',
        'end_time',
        'location',
        'capacity',
        'booked_count',
        'is_available',
        'created_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'slot_date'    => 'date',
            'is_available' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ConsultationSchedule::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->whereColumn('booked_count', '<', 'capacity')
            ->where('slot_date', '>=', now()->toDateString());
    }

    public function hasCapacity(): bool
    {
        return $this->is_available && $this->booked_count < $this->capacity;
    }

    public function getRemainingCapacityAttribute(): int
    {
        return max(0, $this->capacity - $this->booked_count);
    }

    public function getTimeRangeAttribute(): string
    {
        return date('h:i A', strtotime($this->start_time)) . ' – ' . date('h:i A', strtotime($this->end_time));
    }
}
