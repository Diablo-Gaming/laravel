<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class ListBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();

        return view('listBlog', compact('blogs'));
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->route('blogs.index');
    }
}
