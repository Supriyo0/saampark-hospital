<?php
/**
 * Saampark Hospital - video consultation rooms.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

namespace App\Support;

class Telemedicine
{
    /** A long random room name: anyone with the link can join, nobody can guess it. */
    public static function newRoom()
    {
        return config('telemedicine.room_prefix', 'saamparkhospital') . '-' . bin2hex(random_bytes(12));
    }

    public static function url($appointment)
    {
        return config('telemedicine.base_url', 'https://meet.jit.si') . '/' . rawurlencode((string) $appointment->video_room);
    }
}
