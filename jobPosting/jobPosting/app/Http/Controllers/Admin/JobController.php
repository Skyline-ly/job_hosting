<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use Illuminate\Http\Request;

class JobController extends \App\Http\Controllers\Controller
{
    
    public function create()
    {
        return view('admin.jobs.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'location' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'schedule' => 'nullable|string|max:255',
            'contract_period' => 'nullable|string|max:255',
            'position_extension' => 'nullable|string|max:255',
            'employee_type' => 'nullable|string|max:255',
            'eligibility' => 'nullable|string',
            'language_need' => 'nullable|string|max:255',
            'minimum_qualification' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        Post::create($validated);

        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully.');
    }

   
    public function index()
    {
        $posts = Post::latest()->paginate(15);

        return view('admin.jobs.index', compact('posts'));
    }

    
    public function edit(Post $post)
    {
        return view('admin.jobs.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'location' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'schedule' => 'nullable|string|max:255',
            'contract_period' => 'nullable|string|max:255',
            'position_extension' => 'nullable|string|max:255',
            'employee_type' => 'nullable|string|max:255',
            'eligibility' => 'nullable|string',
            'language_need' => 'nullable|string|max:255',
            'minimum_qualification' => 'nullable|string',
        ]);

        $post->update($validated);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully.');
    }

   
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully.');
    }
}
