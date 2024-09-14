<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = 
    [
        [
            'id' => 1,
            'title' => "PHP",
            'author' => "sayed",
            'created_at' => "Monday",
            'description' => "For all the haters, PHP is Amazing!"
        ],
        [
            'id' => 2,
            'title' => 'Python',
            'author' => 'hio',
            'created_at' => "Yesterday",
            'description' => "I don't neet to say that Python is snaky 🐍!"
        ],
        [
            'id' => 3,
            'title' => 'C++',
            'author' => 'taylor',
            'created_at' => "Wednesday",
            'description' => "C++ is the best for DSA."
        ]
    ];

    public function index()
    {
        return view('posts.index', ['posts' => $this->posts]);
    }

    public function show($id)
    {
        $results = array_filter($this->posts, function($cur) use($id) {
            return $cur['id'] == $id;
        });

        if (!empty($results))
        {
            return view('posts.show', ['post' => array_values($results)[0]]);
        }
        else
        {
            return abort(404, "Page Not Found");
        }
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        // Store in the database
        return redirect(route('posts.index'))->with(
            'success-msg', 'The post has been created successfully!'
        );
    }

    public function edit($id)
    {
        $results = array_filter($this->posts, function($cur) use($id) {
            return $cur['id'] == $id;
        });

        if (!empty($results))
        {
            return view('posts.edit', ['post' => array_values($results)[0]]);
        }
        else
        {
            return abort(404, "Page Not Found");
        }
    }

    public function update(Request $request)
    {
        // Update database
        return redirect(route('posts.index'))->with(
            'success-msg', 'The post has been updated successfully!'
        );
    }
    
    public function destroy(Request $request)
    {
        // Delete from database
        return redirect(route('posts.index'))->with(
            'success-msg', 'The post has been deleted successfully!'
        );
    }
}
