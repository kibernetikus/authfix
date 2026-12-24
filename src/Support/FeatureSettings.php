<?php

namespace Azuriom\Plugin\AuthFix\Support;

class FeatureSettings
{
    public const DASHED_OFFLINE_UUID = 'authfix.dashed_offline_uuid';

    public const CASE_INSENSITIVE_USERNAMES = 'authfix.case_insensitive_usernames';

    /**
     * Whether offline UUIDs should be returned with dashes (disabled by default).
     */
    public static function dashedOfflineUuidEnabled(): bool
    {
        return self::boolean(self::DASHED_OFFLINE_UUID, false);
    }

    /**
     * Whether usernames must be unique regardless of letter case (enabled by default).
     */
    public static function caseInsensitiveUsernamesEnabled(): bool
    {
        return self::boolean(self::CASE_INSENSITIVE_USERNAMES, true);
    }

    private static function boolean(string $key, bool $default): bool
    {
        $value = setting($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
