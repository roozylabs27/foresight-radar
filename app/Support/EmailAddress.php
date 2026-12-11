<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * One spelling per mailbox: trimmed and lower case. Stored emails and the emails used to look them
 * up go through this, so matching never depends on the database collation (MySQL compares case-
 * insensitively, Postgres does not).
 */
final class EmailAddress
{
    /** Values that are not strings (a missing or malformed field) pass through for validation to reject. */
    public static function normalize(mixed $email): mixed
    {
        return is_string($email) ? Str::lower(trim($email)) : $email;
    }
}
