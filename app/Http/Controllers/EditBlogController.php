<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class EditBlogController extends Controller
{
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('editBlog', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:100',
            'description' => 'required|max:500'
        ]);

        $blog = Blog::findOrFail($id);

        $blog->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('blogs.index');
    }
}
