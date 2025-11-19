<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read \App\Models\User|null $reporter
 * @property-read \Illuminate\Database\Eloquent\Collection<int,\App\Models\IncidentComment> $comments
 * @mixin \Eloquent
 */
class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'incident_at',
        'user_id',
    ];

    protected $casts = [
        'incident_at' => 'datetime',
    ];

    /** Reporter (nullable if anonymous). */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Admin/Staff comments on this incident. */
    public function comments(): HasMany
    {
        return $this->hasMany(IncidentComment::class)->latest();
    }

    /** Convenience accessor: $incident->reporter_name (IDE-safe) */
    public function getReporterNameAttribute(): string
    {
        $reporter = $this->getRelationValue('reporter'); // avoids magic-property warning
        return optional($reporter)->name ?? 'Anonymous';
    }
}
