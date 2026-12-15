<?php
/**
 * Saampark Hospital - video consultations.
 *
 * Rooms are opened on a Jitsi Meet server. The public meet.jit.si works out of the
 * box; a hospital that wants its calls on its own server sets TELEMED_BASE_URL to a
 * self-hosted Jitsi. Room names are long and random so they cannot be guessed.
 *
 * Copyright (c) 2026 Supriyo Naskar
 * Part of Saampark Hospital
 * Licensed under the MIT License.
 */

return [
    'base_url' => rtrim(env('TELEMED_BASE_URL', 'https://meet.jit.si'), '/'),
    'room_prefix' => env('TELEMED_ROOM_PREFIX', 'saamparkhospital'),
];
