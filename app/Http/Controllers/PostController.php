<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('posts.index', ['posts' => $posts]);
    }

    public function show($id): View
    {
        $post = Post::findOrFail($id);
        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {
        // All users and ids for the dropdown
        $users = User::all(['id', 'name']);
        return view('posts.create', ['users' => $users]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Store in the database
        $post = new Post;
        $post->title = $request->title;
        $post->description = $request->description;
        $post->user_id = $request->user_id;
        $status = $post->save();

        if ($status) {
            return redirect(route('posts.index'))->with(
                'success',
                'Post has been created successfully!'
            );
        } else {
            return redirect(route('posts.index'))->with(
                'error',
                'Post couldn\'t be created!'
            );
        }
    }

    public function edit($id): View
    {
        $post = Post::findOrFail($id);
        $users = User::all(['id', 'name']);

        return view('posts.edit', ['post' => $post, 'users' => $users]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Update database
        $status = Post::where('id', $request->id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id
        ]);

        if ($status) {
            return redirect(route('posts.show', $request->id))->with(
                'success',
                'Post has been updated successfully!'
            );
        } else {
            return redirect(route('posts.show', $request->id))->with(
                'error',
                'Post couldn\'t be updated!'
            );
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        // Delete from database
        $status = Post::where('id', $request->id)->delete();

        if ($status) {
            return redirect(route('posts.index'))->with(
                'success',
                "Post has been deleted successfully!"
            );
        } else {
            return redirect(route('posts.index'))->with(
                'error',
                'Post couldn\'t be deleted!'
            );
        }
    }
}
