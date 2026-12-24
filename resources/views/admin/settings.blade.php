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
                <h2 class="h5 mb-0"><i class="bi bi-info-circle me-1"></i> {{ trans('authfix::admin.settings.info_section') }}</h2>
            </div>
            <div class="card-body">
                <p class="mb-2"><i class="bi bi-check-circle text-success me-1"></i> {{ trans('authfix::admin.settings.info_uuid') }}</p>
                <p class="mb-0"><i class="bi bi-check-circle text-success me-1"></i> {{ trans('authfix::admin.settings.info_username') }}</p>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
        </button>
    </form>
@endsection
