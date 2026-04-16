<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialties',
        'bio',
        'hourly_rate',
        'availability_notes',
        'is_active',
    ];

    protected $casts = [
        'specialties' => 'array',
        'is_active' => 'boolean',
        'hourly_rate' => 'decimal:2',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(ConsultationSchedule::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(ConsultationSlot::class, 'created_by');
    }
}
