@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Job Management</h2>
        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Create New Job</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($posts->isEmpty())
        <div class="alert alert-info">No jobs posted yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->location ?? '—' }}</td>
                            <td>{{ $post->salary ? number_format($post->salary, 2) : '—' }}</td>
                            <td>{{ $post->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.jobs.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-info">View</a>
                                <form action="{{ route('admin.jobs.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this job?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $posts->links() }}
    @endif
</div>
@endsection
