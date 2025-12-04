<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Add this line
use Illuminate\Support\Str;

class UserPostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Auth::user()->posts()->latest()->get();
        return view('user.dashboard', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Add picture validation
        ]);

        $picturePath = null;
        if ($request->hasFile('picture')) {
            $picturePath = $request->file('picture')->store('posts_pictures', 'public');
        }

        Auth::user()->posts()->create([
            'title' => $request->title,
            'slug' => Str::slug($request->title . '-' . uniqid()), // Generate a unique slug
            'content' => strip_tags($request->content), // Sanitize content
            'picture' => $picturePath, // Save picture path
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        return view('user.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        return view('user.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Add picture validation
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title . '-' . uniqid()), // Regenerate slug on update
            'content' => strip_tags($request->content), // Sanitize content
        ];

        if ($request->hasFile('picture')) {
            // Delete old picture if exists
            if ($post->picture) {
                Storage::disk('public')->delete($post->picture);
            }
            $data['picture'] = $request->file('picture')->store('posts_pictures', 'public');
        }

        $post->update($data);

        return redirect()->route('user.dashboard')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('user.dashboard')->with('success', 'Post deleted successfully!');
    }
}