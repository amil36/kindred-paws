<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalTrait extends Model
{
    protected $table = 'traits';

    protected $fillable = ['name', 'icon'];

    public function animals()
    {
        return $this->belongsToMany(Animal::class, 'animal_trait', 'trait_id', 'animal_id');
    }
}
