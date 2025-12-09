@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Job: {{ $post->title }}</h2>

    <form action="{{ route('admin.jobs.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title *</label>
            <input class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $post->title) }}" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description *</label>
            <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="6" required>{{ old('content', $post->content) }}</textarea>
            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Location</label>
                <input class="form-control" name="location" value="{{ old('location', $post->location) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Salary</label>
                <input class="form-control" name="salary" type="number" step="0.01" value="{{ old('salary', $post->salary) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Schedule</label>
                <input class="form-control" name="schedule" value="{{ old('schedule', $post->schedule) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Contract Period</label>
                <input class="form-control" name="contract_period" value="{{ old('contract_period', $post->contract_period) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Position Extension</label>
                <input class="form-control" name="position_extension" value="{{ old('position_extension', $post->position_extension) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Employee Type</label>
                <input class="form-control" name="employee_type" value="{{ old('employee_type', $post->employee_type) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Eligibility</label>
            <textarea class="form-control" name="eligibility" rows="3">{{ old('eligibility', $post->eligibility) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Language Need</label>
            <input class="form-control" name="language_need" value="{{ old('language_need', $post->language_need) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Minimum Qualification</label>
            <textarea class="form-control" name="minimum_qualification" rows="3">{{ old('minimum_qualification', $post->minimum_qualification) }}</textarea>
        </div>

        <button class="btn btn-primary">Update Job</button>
        <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
