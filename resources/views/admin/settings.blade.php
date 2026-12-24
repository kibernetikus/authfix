@extends('admin.layouts.admin')

@section('title', trans('authfix::admin.settings.title'))

@section('content')
    <form action="{{ route('authfix.admin.settings.save') }}" method="POST">
        @csrf

        <div class="card shadow mb-4">
            <div class="card-header">
                <h2 class="h5 mb-0"><i class="bi bi-shield-lock me-1"></i> {{ trans('authfix::admin.settings.password_section') }}</h2>
            </div>
            <div class="card-body">
                <div class="mb-0" style="max-width: 460px;">
                    <label class="form-label" for="minPasswordLength">{{ trans('authfix::admin.settings.min_length') }}</label>
                    <input type="number" class="form-control @error('min_password_length') is-invalid @enderror" id="minPasswordLength" name="min_password_length" min="{{ $minAllowed }}" max="{{ $maxAllowed }}" step="1" required value="{{ old('min_password_length', $minLength) }}">
                    <div class="form-text">{{ trans('authfix::admin.settings.min_length_hint', ['min' => $minAllowed, 'max' => $maxAllowed]) }}</div>
                    @error('min_password_length')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header">
                <h2 class="h5 mb-0"><i class="bi bi-toggles me-1"></i> {{ trans('authfix::admin.settings.features_section') }}</h2>
            </div>
            <div class="card-body">
                <div class="mb-4" style="max-width: 640px;">
                    <input type="hidden" name="dashed_offline_uuid" value="0">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input @error('dashed_offline_uuid') is-invalid @enderror" id="dashedOfflineUuid" name="dashed_offline_uuid" value="1" @checked(old('dashed_offline_uuid', $dashedOfflineUuid))>
                        <label class="form-check-label" for="dashedOfflineUuid">{{ trans('authfix::admin.settings.dashed_uuid') }}</label>
                    </div>
                    <div class="alert alert-warning mt-3 mb-2" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ trans('authfix::admin.settings.dashed_uuid_warning') }}
                    </div>
                    <div class="form-text">{{ trans('authfix::admin.settings.dashed_uuid_hint') }}</div>
                    @error('dashed_offline_uuid')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                </div>

                <div class="mb-0" style="max-width: 640px;">
                    <input type="hidden" name="case_insensitive_usernames" value="0">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input @error('case_insensitive_usernames') is-invalid @enderror" id="caseInsensitiveUsernames" name="case_insensitive_usernames" value="1" @checked(old('case_insensitive_usernames', $caseInsensitiveUsernames))>
                        <label class="form-check-label" for="caseInsensitiveUsernames">{{ trans('authfix::admin.settings.case_insensitive_usernames') }}</label>
                    </div>
                    <div class="form-text">{{ trans('authfix::admin.settings.case_insensitive_usernames_hint') }}</div>
                    @error('case_insensitive_usernames')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
        </button>
    </form>
@endsection
