<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $posts = Post::with('user')->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:255'],
        ]);

        $post = $request->user()->posts()->create($validated);

        if ($request->expectsJson()) {
            return response()->json($post->load('user'), 201);
        }

        return redirect()->route('posts.show', $post)
            ->with('status', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        $post->load('user');

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $this->ensureUserOwnsPost($post);

        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $this->ensureUserOwnsPost($post);

        $post->update($request->validate([
            'description' => ['required', 'string', 'max:255'],
        ]));

        if ($request->expectsJson()) {
            return response()->json($post->load('user'));
        }

        return redirect()->route('posts.show', $post)
            ->with('status', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse|JsonResponse
    {
        $this->ensureUserOwnsPost($post);

        $post->delete();

        if (request()->expectsJson()) {
            return response()->json(null, 204);
        }

        return redirect()->route('posts.index')
            ->with('status', 'Post deleted successfully.');
    }

    /**
     * Ensure the authenticated user owns the given post.
     */
    private function ensureUserOwnsPost(Post $post): void
    {
        abort_unless((int) $post->user_id === (int) auth()->id(), 403);
    }
}
