<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutLog extends Model
{
    protected $fillable = [
        'user_id',
        'exercise_id',
        'sets',
        'repetitions',
        'weight',
        'workout_date',
    ];

    protected function casts(): array
    {
        return [
            'sets' => 'integer',
            'repetitions' => 'integer',
            'weight' => 'decimal:2',
            'workout_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
