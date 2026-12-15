<?php
/**
 * Saampark Hospital - a doctor share policy: a named set of share rules.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SharePolicy extends Model
{
    protected $table = 'share_policy';

    protected $fillable = ['name', 'notes', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function rules(): HasMany
    {
        return $this->hasMany(ShareRule::class, 'share_policy_id');
    }
}
