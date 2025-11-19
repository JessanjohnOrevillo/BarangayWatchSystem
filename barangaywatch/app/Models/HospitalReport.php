<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalReport extends Model
{
    use HasFactory;

    protected $fillable = ['incident_id','status'];

    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class);
    }
}
