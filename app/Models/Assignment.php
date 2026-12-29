<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jiri_id', 'project_id', 'percentage'])]
class Assignment extends Model
{
    public function jiri(): BelongsTo
    {
        return $this->belongsTo(Jiri::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }
}
