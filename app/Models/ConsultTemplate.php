<?php
/**
 * Saampark Hospital - a reusable consultation note template.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultTemplate extends Model
{
    protected $table = 'consult_template';

    protected $fillable = ['name', 'doctor_id', 'fields'];

    protected $casts = ['fields' => 'array'];
}
