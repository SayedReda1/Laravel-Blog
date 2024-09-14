<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('posts.index', ['posts' => Post::all()]);
    }

    public function show($id)
    {
        $result = Post::select()->where('id', $id)->get();
        if ($result->isEmpty())
        {
            return abort(404, "Page Not Found");
        }
        else
        {
            return view('posts.show', ['post' => $result[0]]);
        }
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        // Store in the database
        $new_post = new Post([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description
        ]);
        
        $status = $new_post->save();

        if ($status)
        {
            return redirect(route('posts.index'))->with(
                'success',
                'Post has been created successfully!'
            );
        }
        else
        {
            return redirect(route('posts.index'))->with(
                'error',
                'Post couldn\'t be created!'
            );    
        }
    }

    public function edit($id)
    {
        $result = Post::select()->where('id', $id)->get();
        if ($result->isEmpty())
        {
            return abort(404, "Page Not Found");
        }
        else
        {
            return view('posts.edit', ['post' => $result[0]]);
        }
    }

    public function update(Request $request)
    {
        // Update database
        $status = Post::where('id', $request->id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'author' => $request->author
        ]);

        if ($status)
        {
            return redirect(route('posts.index'))->with(
                'success',
                'Post has been updated successfully!'
            );
        }
        else
        {
            return redirect(route('posts.index'))->with(
                'error',
                'Post couldn\'t be updated!'
            );    
        }
    }

    public function destroy(Request $request)
    {
        // Delete from database
        $status = Post::where('id', $request->id)->delete();

        if ($status)
        {
            return redirect(route('posts.index'))->with(
                'success',
                "Post has been deleted successfully!"
            );
        }
        else
        {
            return redirect(route('posts.index'))->with(
                'error',
                'Post couldn\'t be deleted!'
            );    
        }
    }
}
