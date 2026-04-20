<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientConsentForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'consent_form_id', 'patient_id', 'assigned_by',
        'status', 'signature_data', 'signed_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['signed_at' => 'datetime'];
    }

    public function consentForm(): BelongsTo
    {
        return $this->belongsTo(ConsentForm::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function isSigned(): bool   { return $this->status === 'signed'; }
    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isDeclined(): bool { return $this->status === 'declined'; }
}
