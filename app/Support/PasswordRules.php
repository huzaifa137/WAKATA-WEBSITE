<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

/**
 * One place for "how strong must a password be".
 * Deliberately relaxed: any 4 or more characters, digits only is fine. No letter/number mix, no breached-password check.
 */
class PasswordRules
{
    public const MIN = 4;

    public static function admin(): Password
    {
        return Password::min(self::MIN);
    }

    public static function customer(): Password
    {
        return Password::min(self::MIN);
    }
}
