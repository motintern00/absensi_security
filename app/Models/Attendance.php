<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'shift_id',
        'attendance_date',
        'check_in_time',
        'latitude',
        'longitude',
        'distance_from_office',
        'photo_path',
        'status',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'distance_from_office' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }
}
