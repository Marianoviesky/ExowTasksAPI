<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Team extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'slug'
    ];

    // Généraion automatique du slug
    protected static function booted()
    {
        static::creating(function (Team $team){
            if(empty($team->slug)){
                $team->slug = Str::slug($team->name);
            }
        });
    }

    // Une équipe dispose de plusieurs membres
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

}
