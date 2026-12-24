<?php

namespace Azuriom\Plugin\AuthFix\Rules;

use Azuriom\Models\User;
use Azuriom\Plugin\AuthFix\Support\FeatureSettings;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueUsername implements ValidationRule
{
    public function __construct(private readonly ?User $ignore = null)
    {
    }

    public static function messageFor(mixed $value): string
    {
        return trans('authfix::messages.username_taken', [
            'value' => is_scalar($value) ? (string) $value : '',
        ]);
    }

    /**
     * Check that no other user has the same username, ignoring letter case.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! FeatureSettings::caseInsensitiveUsernamesEnabled()) {
            return;
        }

        if (! is_string($value) || trim($value) === '') {
            return;
        }

        /* Compare in the database so PostgreSQL and MySQL behave the same way */
        $query = User::query()->whereRaw('LOWER(name) = LOWER(?)', [$value]);

        if ($this->ignore !== null && $this->ignore->getKey() !== null) {
            $query->whereKeyNot($this->ignore->getKey());
        }

        if ($query->exists()) {
            $fail(self::messageFor($value));
        }
    }
}
