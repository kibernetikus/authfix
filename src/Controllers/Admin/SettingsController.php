<?php

namespace Azuriom\Plugin\AuthFix\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\Setting;
use Azuriom\Plugin\AuthFix\Support\PasswordPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Auth Fix settings form.
     */
    public function show(): View
    {
        return view('authfix::admin.settings', [
            'minLength' => PasswordPolicy::minLength(),
            'minAllowed' => PasswordPolicy::MIN_LENGTH,
            'maxAllowed' => PasswordPolicy::MAX_LENGTH,
        ]);
    }

    /**
     * Save the minimum password length.
     */
    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'min_password_length' => [
                'required',
                'integer',
                'min:'.PasswordPolicy::MIN_LENGTH,
                'max:'.PasswordPolicy::MAX_LENGTH,
            ],
        ], [
            'min_password_length.required' => trans('authfix::admin.validation.min_length_required'),
            'min_password_length.integer' => trans('authfix::admin.validation.min_length_integer'),
            'min_password_length.min' => trans('authfix::admin.validation.min_length_min', ['min' => PasswordPolicy::MIN_LENGTH]),
            'min_password_length.max' => trans('authfix::admin.validation.min_length_max', ['max' => PasswordPolicy::MAX_LENGTH]),
        ], [
            'min_password_length' => trans('authfix::admin.settings.min_length'),
        ]);

        Setting::updateSettings([
            PasswordPolicy::SETTING_KEY => (int) $validated['min_password_length'],
        ]);

        return to_route('authfix.admin.settings')
            ->with('success', trans('messages.status.success'));
    }
}
