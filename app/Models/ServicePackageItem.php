<?php
/**
 * Saampark Hospital - one service included in a package.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackageItem extends Model
{
    protected $table = 'service_package_item';

    protected $fillable = ['package_id', 'component_id', 'quantity'];
}
