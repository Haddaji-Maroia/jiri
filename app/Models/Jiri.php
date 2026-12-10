<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['name','date','begins_at','ends_at','status','user_id', 'slug'])]
class Jiri extends Model
{
    use HasUuids, HasFactory;

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'attendances')
            ->withPivot('role');
    }

    public function evaluated(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', 'evaluated');
    }

    public function evaluators(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', 'evaluator');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'assignments');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Jiri $jiri) {
            $jiri->generateSlug();
        });
    }

    public function generateSlug(): void
    {
        $this->slug = Str::slug($this->name) . '-' . Str::random(4);
    }

}
