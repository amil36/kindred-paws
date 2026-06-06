<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalImage extends Model
{
    protected $fillable = [
        'animal_id', 'image_path', 'alt_text', 'order', 'is_cover',
    ];

    protected function casts(): array
    {
        return ['is_cover' => 'boolean'];
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
