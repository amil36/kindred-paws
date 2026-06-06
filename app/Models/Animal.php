<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\AnimalTrait;
use Illuminate\Support\Str;

class Animal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'type', 'breed', 'gender',
        'age_category', 'age_years', 'color', 'weight_kg',
        'description', 'personality', 'story',
        'vaccinated', 'sterilized', 'microchipped',
        'child_friendly', 'pet_friendly',
        'status', 'badge', 'location', 'shelter_name', 'cover_image',
    ];

    protected function casts(): array
    {
        return [
            'vaccinated'     => 'boolean',
            'sterilized'     => 'boolean',
            'microchipped'   => 'boolean',
            'child_friendly' => 'boolean',
            'pet_friendly'   => 'boolean',
            'age_years'      => 'float',
            'weight_kg'      => 'float',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($animal) {
            if (empty($animal->slug)) {
                $animal->slug = Str::slug($animal->name) . '-' . Str::random(5);
            }
        });
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function images()
    {
        return $this->hasMany(AnimalImage::class)->orderBy('order');
    }

    public function traits()
    {
        return $this->belongsToMany(AnimalTrait::class, 'animal_trait', 'animal_id', 'trait_id');
    }

    public function applications()
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeOfType($query, $type)
    {
        return $query->when($type && $type !== 'all', fn($q) => $q->where('type', $type));
    }

    public function scopeOfAge($query, array $ages)
    {
        return $query->when(count($ages), fn($q) => $q->whereIn('age_category', $ages));
    }

    public function scopeSearch($query, $term)
    {
        return $query->when($term, fn($q) => $q->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('breed', 'like', "%{$term}%")
              ->orWhere('location', 'like', "%{$term}%");
        }));
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/placeholder-animal.jpg');
    }

    public function getAgeLabelAttribute(): string
    {
        return match($this->age_category) {
            'puppy'  => 'Anak',
            'young'  => 'Muda',
            'adult'  => 'Dewasa',
            'senior' => 'Senior',
            default  => 'Unknown',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'dog'   => 'Anjing',
            'cat'   => 'Kucing',
            'other' => 'Lainnya',
            default => 'Unknown',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male' ? 'Jantan' : 'Betina';
    }

    public function getBadgeLabelAttribute(): ?string
    {
        return match($this->badge) {
            'new_arrival' => 'New Arrival',
            'urgent'      => 'Urgent',
            default       => null,
        };
    }

    public function getBadgeColorAttribute(): string
    {
        return match($this->badge) {
            'new_arrival' => 'bg-primary text-on-primary',
            'urgent'      => 'bg-error text-on-error',
            default       => '',
        };
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
