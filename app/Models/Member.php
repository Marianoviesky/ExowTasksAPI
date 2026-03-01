<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasFactory, HasUuids, HasApiTokens;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'team_id',
        'joined_at',
    ];

    protected $hidden = [
        'password'
    ];


    // typage des dates
    protected $casts = [
        'joined_at'=>'datetime',
    ];

    // Un membre appartient à une équipe
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    // Un membre peut créer 1 ou plusieurs tâches
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    // Plusieurs tâches peuvent être assignées à un membre
    public function assignedTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'member_task');
    }
}
