<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ConsultationRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_number',
        'public_token',
        'student_id',
        'research_topic_id',
        'research_stage',
        'research_title',
        'consultation_purpose',
        'current_chapter',
        'preferred_date',
        'preferred_time',
        'urgency_level',
        'cover_charges',
        'communication_mode',
        'status',
        'student_message',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'reviewed_at'    => 'datetime',
        ];
    }

    public static function generateReferenceNumber(): string
    {
        $year  = now()->year;
        $count = self::whereYear('created_at', $year)->withTrashed()->count() + 1;

        return sprintf('WBS-%d-%04d', $year, $count);
    }

    protected static function booted(): void
    {
        static::creating(function (ConsultationRequest $request): void {
            if (! $request->public_token) {
                $request->public_token = Str::random(40);
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function researchTopic(): BelongsTo
    {
        return $this->belongsTo(ResearchTopic::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function schedule(): HasOne
    {
        return $this->hasOne(ConsultationSchedule::class);
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeUrgent($query)
    {
        return $query->where('urgency_level', 'high');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'      => 'badge-warning',
            'under_review' => 'badge-info',
            'approved'     => 'badge-primary',
            'scheduled'    => 'badge-secondary',
            'completed'    => 'badge-success',
            'cancelled'    => 'badge-danger',
            'no_show'      => 'badge-dark',
            default        => 'badge-secondary',
        };
    }

    public function getUrgencyBadgeClassAttribute(): string
    {
        return match ($this->urgency_level) {
            'high'   => 'badge-danger',
            'medium' => 'badge-warning',
            'low'    => 'badge-success',
            default  => 'badge-secondary',
        };
    }
}
