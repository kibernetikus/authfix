<?php

namespace Azuriom\Plugin\AuthFix\Http\Controllers\Auth;

use Azuriom\Http\Controllers\Auth\RegisterController as BaseRegisterController;
use Azuriom\Plugin\AuthFix\Rules\UniqueUsername;
use Azuriom\Plugin\AuthFix\Support\FeatureSettings;

class RegisterController extends BaseRegisterController
{
    /**
     * Get a validator for an incoming registration request.
     *
     * Keeps all the core rules and appends the case-insensitive username check.
     */
    protected function validator(array $data)
    {
        $validator = parent::validator($data);

        if (! FeatureSettings::caseInsensitiveUsernamesEnabled()) {
            return $validator;
        }

        $validator->addRules([
            'name' => [new UniqueUsername()],
        ]);

        /* Use the same clear message for both the core "unique" rule and our check */
        $validator->setCustomMessages([
            'name.unique' => UniqueUsername::messageFor($data['name'] ?? ''),
        ]);

        return $validator;
    }
}
