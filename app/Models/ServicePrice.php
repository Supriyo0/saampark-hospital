<?php
/**
 * Saampark Hospital - the price of one service for one patient type, outpatient and inpatient.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePrice extends Model
{
    protected $table = 'service_price';

    protected $fillable = ['payment_category_id', 'patient_type_id', 'opd_price', 'ipd_price'];

    protected $casts = ['opd_price' => 'decimal:2', 'ipd_price' => 'decimal:2'];
}
