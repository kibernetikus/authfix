<?php

namespace Azuriom\Plugin\AuthFix\Support;

class PasswordPolicy
{
    public const SETTING_KEY = 'authfix.min_password_length';

    public const DEFAULT_MIN_LENGTH = 8;

    public const MIN_LENGTH = 4;

    public const MAX_LENGTH = 64;

    /**
     * Effective minimum password length (clamped to the allowed range).
     */
    public static function minLength(): int
    {
        $value = setting(self::SETTING_KEY);

        if ($value === null || $value === '') {
            return self::DEFAULT_MIN_LENGTH;
        }

        return self::clamp((int) $value);
    }

    public static function clamp(int $value): int
    {
        return max(self::MIN_LENGTH, min(self::MAX_LENGTH, $value));
    }
}
