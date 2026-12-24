<?php

namespace Azuriom\Plugin\AuthFix\Http\Requests;

use Azuriom\Http\Requests\UserRequest as BaseUserRequest;
use Azuriom\Models\User;
use Azuriom\Plugin\AuthFix\Rules\UniqueUsername;

class UserRequest extends BaseUserRequest
{
    /**
     * Admin user create/edit rules with the case-insensitive username check.
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $user = $this->route('user');

        $rules['name'][] = new UniqueUsername($user instanceof User ? $user : null);

        return $rules;
    }

    /**
     * Use the plugin message for exact-case duplicates as well.
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'name.unique' => UniqueUsername::messageFor($this->input('name')),
        ]);
    }
}
