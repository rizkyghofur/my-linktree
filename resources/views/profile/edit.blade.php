@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold">{{ __('messages.edit_profile') }}</h4>
            </div>

            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <div class="mb-3">
                                @if(auth()->user()->photo_path)
                                    <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" alt="Profile Photo" class="rounded-circle img-fluid" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; border: 2px dashed #dee2e6;">
                                        <i class="bi bi-person text-secondary" style="font-size: 4rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <label for="photo" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-camera"></i> {{ __('messages.change_photo') }}
                            </label>
                            <input type="file" id="photo" name="photo" class="d-none" accept="image/*" onchange="document.querySelector('.submit-btn').click()">
                            @error('photo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">{{ __('messages.name') }}</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">{{ __('messages.email') }}</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">{{ __('messages.bio_description') }}</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', auth()->user()->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-palette me-2"></i> {{ __('messages.public_theme') }}</h5>
                                <div class="row g-2">
                                    @php
                                        $themes = [
                                            'default' => 'Default Gradient',
                                            'ocean' => 'Ocean Blue',
                                            'sunset' => 'Sunset Orange',
                                            'dark' => 'Dark Mode',
                                            'minimal' => 'Minimal Light'
                                        ];
                                    @endphp
                                    @foreach($themes as $key => $label)
                                        <div class="col-6">
                                            <input type="radio" class="btn-check" name="public_theme" id="theme_{{ $key }}" value="{{ $key }}" {{ old('public_theme', auth()->user()->public_theme) == $key ? 'checked' : '' }}>
                                            <label class="btn btn-outline-secondary w-100" for="theme_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('public_theme')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <div class="mb-5">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-gear me-2"></i> Page Settings</h5>
                                
                                <!-- Site Title -->
                                <div class="mb-3">
                                    <label for="site_title" class="form-label fw-bold">Site Title</label>
                                    <input id="site_title" type="text" class="form-control @error('site_title') is-invalid @enderror" name="site_title" value="{{ old('site_title', auth()->user()->site_title) }}" placeholder="e.g. My Awesome Links">
                                    @error('site_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Meta Description -->
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label fw-bold">Meta Description</label>
                                    <textarea id="meta_description" class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="3" placeholder="Brief description for SEO...">{{ old('meta_description', auth()->user()->meta_description) }}</textarea>
                                    @error('meta_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Favicon -->
                                <div class="mb-3">
                                    <label for="favicon" class="form-label fw-bold">Favicon</label>
                                    <input id="favicon" type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon">
                                    <div class="form-text">Recommended: 32x32 or 64x64 PNG/ICO. Max 1MB.</div>
                                    @if(auth()->user()->favicon_path)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . auth()->user()->favicon_path) }}" alt="Current Favicon" width="32" class="border rounded p-1">
                                            <span class="text-muted small ms-2">Current Favicon</span>
                                        </div>
                                    @endif
                                    @error('favicon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">{{ __('messages.change_password') }} <small class="text-muted fw-normal">(Leave blank to keep current)</small></h5>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('messages.new_password') }}</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">{{ __('messages.confirm_new_password') }}</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary btn-lg px-5 submit-btn">{{ __('messages.save_changes') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
