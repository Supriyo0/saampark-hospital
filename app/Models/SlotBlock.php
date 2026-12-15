<?php
/**
 * Saampark Hospital - a doctor unavailable on a date: a whole day off or part of one.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotBlock extends Model
{
    protected $table = 'slot_block';

    protected $fillable = ['doctor_id', 'date', 'start_time', 'end_time', 'reason'];
}
