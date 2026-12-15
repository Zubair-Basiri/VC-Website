<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposedTitle extends Model
{
    protected $fillable = [
        'title_code', 'faculty_id',
        'title_ps', 'title_dr', 'title_ar', 'title_en',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }
}