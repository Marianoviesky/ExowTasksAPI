<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
        'created_by'
    ];

    protected $casts = [
        'due_date'=>'date',
    ];

    // Une tâche est créee par un membre
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'created_by');

    }

    // Une tâche est assignée à 1 ou plusieurs membres
    public function assigners(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'member_task');
    }
}
