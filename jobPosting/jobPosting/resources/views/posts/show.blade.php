@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $post->title }}</h2>
    <p class="text-muted">By {{ $post->user->name ?? 'Guest' }} • {{ $post->created_at->format('M d, Y H:i') }}</p>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Description</h5>
            <p>{{ $post->content }}</p>

            <ul class="list-unstyled">
                @if($post->location)<li><strong>Location:</strong> {{ $post->location }}</li>@endif
                @if($post->salary)<li><strong>Salary:</strong> {{ number_format($post->salary, 2) }}</li>@endif
                @if($post->schedule)<li><strong>Schedule:</strong> {{ $post->schedule }}</li>@endif
                @if($post->contract_period)<li><strong>Contract Period:</strong> {{ $post->contract_period }}</li>@endif
                @if($post->position_extension)<li><strong>Position Extension:</strong> {{ $post->position_extension }}</li>@endif
                @if($post->employee_type)<li><strong>Employee Type:</strong> {{ $post->employee_type }}</li>@endif
                @if($post->eligibility)<li><strong>Eligibility:</strong> {{ $post->eligibility }}</li>@endif
                @if($post->language_need)<li><strong>Language Need:</strong> {{ $post->language_need }}</li>@endif
                @if($post->minimum_qualification)<li><strong>Minimum Qualification:</strong> {{ $post->minimum_qualification }}</li>@endif
            </ul>
        </div>
    </div>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    @auth
        @if(!auth()->user()->is_admin)
            <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#applyForm">Apply</button>

            <div class="collapse mt-3" id="applyForm">
                <form action="{{ route('posts.apply', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Cover Letter</label>
                        <textarea name="cover_letter" class="form-control" rows="5">{{ old('cover_letter') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Resume (PDF, DOC, DOCX - Max 5MB)</label>
                        <input name="resume" type="file" class="form-control" accept=".pdf,.doc,.docx">
                    </div>
                    <button class="btn btn-primary">Submit Application</button>
                </form>
            </div>
        @else
            <a href="{{ route('admin.jobs.edit', $post) }}" class="btn btn-warning">Edit</a>

            <form action="{{ route('admin.jobs.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">Log in to Apply</a>
    @endauth
</div>
@endsection
