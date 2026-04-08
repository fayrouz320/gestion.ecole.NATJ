<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'full_name', 'cycle', 'order'];

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    public function students(): HasMany
    {
        return $this->hasManyThrough(Student::class, Group::class);
    }

    public function getStudentCountAttribute(): int
    {
        return $this->groups->sum('current_students');
    }
}
