<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'matric_number',
        'program',
        'region',
        'district',
        'location_description',
        'faculty',
        'university',
        'supervisor_name',
        'enrollment_year',
    ];

    public function consultationRequests(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name . ($this->matric_number ? " ({$this->matric_number})" : '');
    }
}
