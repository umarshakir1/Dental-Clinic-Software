<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'date_of_birth', 'age', 'gender',
        'phone', 'email', 'address', 'blood_group', 'medical_history',
        'allergies', 'emergency_contact',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(PatientFile::class);
    }

    public function treatments(): BelongsToMany
    {
        return $this->belongsToMany(Treatment::class, 'patient_treatment')
            ->withPivot('appointment_id', 'notes', 'performed_at')
            ->withTimestamps();
    }

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'doctor_patient')
            ->withPivot('treatment_type', 'is_primary', 'assigned_at');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
              ->orWhere('last_name', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%");
        });
    }

    public function scopeFilterGender($query, ?string $gender)
    {
        return $gender ? $query->where('gender', $gender) : $query;
    }

    public function scopeFilterDoctor($query, $doctorId)
    {
        return $doctorId
            ? $query->whereHas('doctors', fn($q) => $q->where('doctors.id', $doctorId))
            : $query;
    }

    public function scopeFilterTreatmentType($query, ?string $type)
    {
        return $type
            ? $query->whereHas('doctors', fn($q) => $q->where('doctor_patient.treatment_type', $type))
            : $query;
    }

    public function scopeFilterAgeRange($query, $min, $max)
    {
        if ($min) $query->where(fn($q) => $q->where('age', '>=', $min)->orWhereRaw(
            'TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= ?', [$min]
        ));
        if ($max) $query->where(fn($q) => $q->where('age', '<=', $max)->orWhereRaw(
            'TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) <= ?', [$max]
        ));
        return $query;
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAgeAttribute(): ?int
    {
        $stored = $this->attributes['age'] ?? null;
        if ($stored !== null) {
            return (int) $stored;
        }
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }
}
