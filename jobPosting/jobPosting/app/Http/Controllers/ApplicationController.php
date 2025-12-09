<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Post;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    
    public function index(Request $request)
    {
        if (!$request->user()->is_admin) {
            abort(403);
        }

        $query = Application::with('post', 'user')->latest();
        if ($postId = $request->get('post_id')) {
            $query->where('post_id', $postId);
        }

        $applications = $query->paginate(20);

        return view('applications.index', compact('applications'));
    }

 
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        
        if ($request->user()->is_admin) {
            abort(403, 'Admins cannot apply to jobs.');
        }

       
        $exists = Application::where('post_id', $post->id)->where('user_id', $request->user()->id)->exists();
        if ($exists) {
            return back()->with('warning', 'You have already applied to this job.');
        }

        $data = [
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'cover_letter' => $request->cover_letter,
        ];

        
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $path = $file->store('resumes/' . auth()->id(), 'public');
            $data['resume_path'] = $path;
        }

        Application::create($data);

        return back()->with('success', 'Application submitted.');
    }
}
