<?php
/**
 * Saampark Hospital - one site of a multi-branch hospital.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HospitalBranch extends Model
{
    protected $table = 'hospital_branch';

    protected $fillable = ['name', 'address', 'phone', 'active'];

    protected $casts = ['active' => 'boolean'];
}
