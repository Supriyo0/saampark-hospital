<?php
/**
 * Saampark Hospital - an exam on the radiology catalogue.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RadiologyExam extends Model
{
    protected $table = 'radiology_exam';

    protected $fillable = ['name', 'modality', 'payment_category_id', 'report_template', 'active'];

    protected $casts = ['active' => 'boolean'];

    public const MODALITIES = ['xray' => 'X-ray', 'ultrasound' => 'Ultrasound', 'ct' => 'CT', 'mri' => 'MRI',
        'mammography' => 'Mammography', 'fluoroscopy' => 'Fluoroscopy', 'other' => 'Other'];
}
