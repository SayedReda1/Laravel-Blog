<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        // User::create([
        //     'name' => 'sayed',
        //     'email' => 'sayed@test.com',
        //     'password' => 'test1234'
        // ]);
        // User::create([
        //     'name' => 'ahmed',
        //     'email' => 'ahmed@test.com',
        //     'password' => 'test1234'
        // ]); 

        $posts = Post::with('user')->get();
        return view('posts.index', ['posts' => $posts]);
    }

    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {
        $users = User::all(['id', 'name']);
        return view('posts.create', ['users' => $users]);
    }

    public function store(Request $request)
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

    public function edit($id)
    {
        $post = Post::with('user')->findOrFail($id);
        $users = User::all(['id', 'name']);

        return view('posts.edit', ['post' => $post, 'users' => $users]);
    }

    public function update(Request $request)
    {
        // Update database
        $status = Post::find($request->id)->update([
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

    public function destroy(Request $request)
    {
        // Delete from database
        $status = Post::find($request->id)->delete();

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
