<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level_id', 'capacity', 'current_students'];

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'professor_group')
                    ->withPivot('subject', 'is_main');
    }

    public function getFullNameAttribute(): string
    {
        return $this->level->full_name . ' - Groupe ' . $this->name;
    }

    public function hasAvailableSpace(): bool
    {
        return $this->current_students < $this->capacity;
    }
}
