@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Posts</h2>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Create Job</a>
            @endif
        @endauth
    </div>

    <form method="GET" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Job title">
            </div>
            <div class="col-md-3">
                <input name="location" value="{{ request('location') }}" class="form-control" placeholder="Location">
            </div>
            <div class="col-md-2">
                <input name="salary_min" value="{{ request('salary_min') }}" class="form-control" placeholder="Min salary">
            </div>
            <div class="col-md-2">
                <input name="salary_max" value="{{ request('salary_max') }}" class="form-control" placeholder="Max salary">
            </div>
            <div class="col-md-1">
                <button class="btn btn-outline-secondary w-100">Search</button>
            </div>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ Str::limit($post->content, 200) }}</p>
                <p class="text-muted small">By {{ $post->user->name ?? 'Guest' }} • {{ $post->created_at->diffForHumans() }}</p>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">View</a>
            </div>
        </div>
    @endforeach

    <div class="mt-3">
        {{ $posts->links() }}
    </div>
</div>
@endsection
