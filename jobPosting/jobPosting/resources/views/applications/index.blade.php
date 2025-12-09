@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Job Applications</h2>

    @if($applications->isEmpty())
        <div class="alert alert-info">No applications yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Applicant</th>
                        <th>Applied</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                        <tr>
                            <td>{{ $app->post->title }}</td>
                            <td>{{ $app->user->name }}</td>
                            <td>{{ $app->created_at->format('M d, Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#app-{{ $app->id }}">View Details</button>
                            </td>
                        </tr>
                        <tr class="collapse" id="app-{{ $app->id }}">
                            <td colspan="4">
                                <div class="p-3">
                                    <p><strong>Email:</strong> {{ $app->user->email }}</p>
                                    @if($app->cover_letter)
                                        <p><strong>Cover Letter:</strong></p>
                                        <p>{{ $app->cover_letter }}</p>
                                    @endif
                                    @if($app->resume_path)
                                        <p><strong>Resume:</strong> <a href="{{ asset('storage/' . $app->resume_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Download</a></p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $applications->links() }}
    @endif
</div>
@endsection

