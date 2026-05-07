<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class CreateBlogController extends Controller
{
    public function create()
    {
        return view('createBlog');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:100',
            'description' => 'required|max:500'
        ]);

        Blog::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('blogs.index');
    }
}
