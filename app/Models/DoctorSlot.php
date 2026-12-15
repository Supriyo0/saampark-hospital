<?php
/**
 * Saampark Hospital - a weekly clinic window for a doctor, cut into booking slots.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSlot extends Model
{
    protected $table = 'doctor_slot';

    protected $fillable = ['doctor_id', 'weekday', 'start_time', 'end_time', 'slot_minutes', 'active'];

    protected $casts = ['active' => 'boolean', 'weekday' => 'integer', 'slot_minutes' => 'integer'];

    public const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
}
