<?php

namespace Azuriom\Plugin\AuthFix\Http\Controllers;

use Azuriom\Http\Controllers\ProfileController as BaseProfileController;
use Azuriom\Plugin\AuthFix\Rules\UniqueUsername;
use Azuriom\Plugin\AuthFix\Support\FeatureSettings;
use Azuriom\Rules\Username;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends BaseProfileController
{
    /**
     * Update the user's username with an extra case-insensitive uniqueness check.
     */
    public function updateName(Request $request): RedirectResponse
    {
        if (! FeatureSettings::caseInsensitiveUsernamesEnabled()) {
            return parent::updateName($request);
        }

        abort_if(oauth_login() || ! setting('user.change_name'), 403);

        $validated = $this->validate($request, [
            'name' => [
                'required', 'max:25', new Username(),
                Rule::unique('users', 'name')->ignore($request->user()),
                new UniqueUsername($request->user()),
            ],
        ], [
            'name.unique' => UniqueUsername::messageFor($request->input('name')),
        ]);

        $request->user()->update($validated);

        return to_route('profile.index')
            ->with('success', trans('messages.profile.updated'));
    }
}
