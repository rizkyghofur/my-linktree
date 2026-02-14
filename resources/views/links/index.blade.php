@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">{{ __('messages.my_links') }}</h2>
                <p class="text-muted mb-0">Manage and organize your public links.</p>
            </div>
            <a href="{{ route('links.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> {{ __('messages.add_new_link') }}
            </a>
        </div>

        @if($links->count() > 0)
            <div class="row">
                @foreach($links as $link)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="card-title fw-bold text-truncate">
                                            @if($link->type == 'social')
                                                <i class="bi bi-{{ $link->icon }} me-1 text-primary"></i>
                                            @endif
                                            {{ $link->title }}
                                            @if($link->type == 'social')
                                                <span class="badge bg-light text-dark border ms-1" style="font-size: 0.7em;">Social</span>
                                            @endif
                                        </h5>
                                        <a href="{{ $link->url }}" target="_blank" class="text-decoration-none text-muted d-block text-truncate mb-3">
                                            <i class="bi bi-link-45deg"></i> {{ $link->url }}
                                        </a>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('links.edit', $link) }}"><i class="bi bi-pencil me-2"></i> {{ __('messages.edit') }}</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('links.destroy', $link) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('messages.confirm_delete') }}')">
                                                        <i class="bi bi-trash me-2"></i> {{ __('messages.delete') }}
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <a href="{{ $link->url }}" target="_blank" class="btn btn-outline-light text-dark border">
                                        Test Link <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3 text-muted display-1">
                    <i class="bi bi-link"></i>
                </div>
                <h3>No links yet</h3>
                <p class="text-muted">Start building your Linktree by adding your first link.</p>
                <a href="{{ route('links.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg"></i> {{ __('messages.add_new_link') }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
