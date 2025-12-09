@extends('layouts.app')

@section('content')
<div class="container">
    <h2>My Account</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h5>{{ $user->name }}</h5>
            <p>{{ $user->email }}</p>
            <p class="text-muted">Joined {{ $user->created_at->format('M d, Y') }}</p>
            @if($user->is_admin)
                <span class="badge bg-warning">Admin</span>
            @endif
        </div>
    </div>

    <h4>My Applications</h4>

    @forelse($applications as $app)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $app->post->title }}</h5>
                <p class="text-muted">Applied {{ $app->created_at->diffForHumans() }}</p>
                @if($app->cover_letter)
                    <p><strong>Cover Letter:</strong> {{ Str::limit($app->cover_letter, 100) }}</p>
                @endif
                @if($app->resume_path)
                    <p><a href="{{ asset('storage/' . $app->resume_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Download Resume</a></p>
                @endif
                <a href="{{ route('posts.show', $app->post) }}" class="btn btn-sm btn-primary">View Job</a>
            </div>
        </div>
    @empty
        <p>You haven't applied to any jobs yet.</p>
    @endforelse

</div>
@endsection
