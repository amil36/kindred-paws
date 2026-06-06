<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdoptionApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'animal_id',
        'applicant_name', 'applicant_email', 'applicant_phone',
        'applicant_address', 'applicant_city', 'applicant_province',
        'home_type', 'has_yard', 'has_other_pets', 'other_pets_description',
        'pet_friendly_environment', 'environment_description',
        'adoption_reason', 'agreed_to_terms', 'agreed_to_followup',
        'status', 'admin_notes', 'reviewed_at', 'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'has_yard'               => 'boolean',
            'has_other_pets'         => 'boolean',
            'pet_friendly_environment' => 'boolean',
            'agreed_to_terms'        => 'boolean',
            'agreed_to_followup'     => 'boolean',
            'reviewed_at'            => 'datetime',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Menunggu',
            'reviewing' => 'Ditinjau',
            'approved'  => 'Disetujui',
            'rejected'  => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default     => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'bg-tertiary-container/40 text-on-tertiary-container',
            'reviewing' => 'bg-secondary-container/40 text-on-secondary-container',
            'approved'  => 'bg-secondary-container text-on-secondary-container',
            'rejected'  => 'bg-error-container text-on-error-container',
            'cancelled' => 'bg-surface-container-high text-on-surface-variant',
            default     => '',
        };
    }

    public function getHomeLabelAttribute(): string
    {
        return match($this->home_type) {
            'house'     => 'Rumah',
            'apartment' => 'Apartemen',
            'boarding'  => 'Kos/Kontrakan',
            'other'     => 'Lainnya',
            default     => 'Unknown',
        };
    }
}
