<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    protected $fillable = ['name_en', 'name_ps', 'name_dr', 'name_ar'];

    public function titles(): HasMany
    {
        return $this->hasMany(ProposedTitle::class);
    }

    public function proposedTitles(): HasMany
    {
        return $this->hasMany(ProposedTitle::class, 'faculty_id');
    }
}