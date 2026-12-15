<?php
/**
 * Saampark Hospital - kinds of billable service, for reporting.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Support;

class ServiceKinds
{
    public const KINDS = [
        'consultation' => 'Consultation', 'procedure' => 'Procedure', 'lab' => 'Laboratory', 'radiology' => 'Radiology',
        'dialysis' => 'Dialysis', 'ot' => 'Operation theatre', 'room' => 'Room and ward', 'package' => 'Package',
        'pharmacy' => 'Pharmacy', 'donation' => 'Donation', 'misc' => 'Miscellaneous',
    ];

    public static function label($kind)
    {
        return self::KINDS[$kind] ?? 'Other';
    }
}
