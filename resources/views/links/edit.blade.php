@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold">{{ __('messages.update_link') }}</h4>
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ route('links.update', $link->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">{{ __('messages.title') }}</label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $link->title) }}" required autofocus>
                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="url" class="form-label fw-bold">{{ __('messages.url') }}</label>
                        <input type="url" class="form-control form-control-lg @error('url') is-invalid @enderror" id="url" name="url" value="{{ old('url', $link->url) }}" required>
                        @error('url')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="type" class="form-label fw-bold">{{ __('messages.link_type') }}</label>
                            <select class="form-select form-select-lg @error('type') is-invalid @enderror" id="type" name="type">
                                <option value="button" {{ old('type', $link->type) == 'button' ? 'selected' : '' }}>{{ __('messages.standard_button') }}</option>
                                <option value="social" {{ old('type', $link->type) == 'social' ? 'selected' : '' }}>{{ __('messages.social_icon') }}</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="icon" class="form-label fw-bold">{{ __('messages.icon') }} (for Social)</label>
                            <select class="form-select form-select-lg @error('icon') is-invalid @enderror" id="icon" name="icon">
                                <option value="">{{ __('messages.select_icon') }}</option>
                                <option value="instagram" {{ old('icon', $link->icon) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                                <option value="facebook" {{ old('icon', $link->icon) == 'facebook' ? 'selected' : '' }}>Facebook</option>
                                <option value="twitter" {{ old('icon', $link->icon) == 'twitter' ? 'selected' : '' }}>Twitter / X</option>
                                <option value="linkedin" {{ old('icon', $link->icon) == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                <option value="github" {{ old('icon', $link->icon) == 'github' ? 'selected' : '' }}>GitHub</option>
                                <option value="youtube" {{ old('icon', $link->icon) == 'youtube' ? 'selected' : '' }}>YouTube</option>
                                <option value="tiktok" {{ old('icon', $link->icon) == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                                <option value="whatsapp" {{ old('icon', $link->icon) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                <option value="envelope" {{ old('icon', $link->icon) == 'envelope' ? 'selected' : '' }}>Email</option>
                                <option value="globe" {{ old('icon', $link->icon) == 'globe' ? 'selected' : '' }}>Website</option>
                            </select>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('links.index') }}" class="btn btn-outline-secondary btn-lg px-4">{{ __('messages.cancel') }}</a>
                        <button type="submit" class="btn btn-primary btn-lg px-5">{{ __('messages.update_link') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
