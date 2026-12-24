<?php

namespace Azuriom\Plugin\AuthFix\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\Setting;
use Azuriom\Plugin\AuthFix\Support\FeatureSettings;
use Azuriom\Plugin\AuthFix\Support\OfflineUuid;
use Azuriom\Plugin\AuthFix\Support\PasswordPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'dashedOfflineUuid' => FeatureSettings::dashedOfflineUuidEnabled(),
            'caseInsensitiveUsernames' => FeatureSettings::caseInsensitiveUsernamesEnabled(),
        ]);
    }

    /**
     * Save the plugin settings.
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
            'dashed_offline_uuid' => ['required', 'boolean'],
            'case_insensitive_usernames' => ['required', 'boolean'],
        ], [
            'min_password_length.required' => trans('authfix::admin.validation.min_length_required'),
            'min_password_length.integer' => trans('authfix::admin.validation.min_length_integer'),
            'min_password_length.min' => trans('authfix::admin.validation.min_length_min', ['min' => PasswordPolicy::MIN_LENGTH]),
            'min_password_length.max' => trans('authfix::admin.validation.min_length_max', ['max' => PasswordPolicy::MAX_LENGTH]),
            'dashed_offline_uuid.required' => trans('authfix::admin.validation.boolean'),
            'dashed_offline_uuid.boolean' => trans('authfix::admin.validation.boolean'),
            'case_insensitive_usernames.required' => trans('authfix::admin.validation.boolean'),
            'case_insensitive_usernames.boolean' => trans('authfix::admin.validation.boolean'),
        ], [
            'min_password_length' => trans('authfix::admin.settings.min_length'),
            'dashed_offline_uuid' => trans('authfix::admin.settings.dashed_uuid'),
            'case_insensitive_usernames' => trans('authfix::admin.settings.case_insensitive_usernames'),
        ]);

        $minLength = (int) $validated['min_password_length'];
        $dashedOfflineUuid = $request->boolean('dashed_offline_uuid');
        $caseInsensitiveUsernames = $request->boolean('case_insensitive_usernames');
        $migrateOfflineUuids = $dashedOfflineUuid && ! FeatureSettings::dashedOfflineUuidEnabled();

        DB::transaction(function () use ($minLength, $dashedOfflineUuid, $caseInsensitiveUsernames, $migrateOfflineUuids): void {
            if ($migrateOfflineUuids) {
                OfflineUuid::migrateExistingToDashed();
            }

            Setting::updateSettings([
                PasswordPolicy::SETTING_KEY => $minLength,
                FeatureSettings::DASHED_OFFLINE_UUID => $dashedOfflineUuid,
                FeatureSettings::CASE_INSENSITIVE_USERNAMES => $caseInsensitiveUsernames,
            ]);
        });

        return to_route('authfix.admin.settings')
            ->with('success', trans('messages.status.success'));
    }
}
