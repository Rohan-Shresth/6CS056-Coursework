<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FitnessClass extends Model
{
    protected $fillable = [
        'trainer_id',
        'name',
        'description',
        'schedule',
        'duration',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'schedule' => 'datetime',
            'duration' => 'integer',
            'capacity' => 'integer',
        ];
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function classBookings(): HasMany
    {
        return $this->hasMany(ClassBooking::class);
    }
}
