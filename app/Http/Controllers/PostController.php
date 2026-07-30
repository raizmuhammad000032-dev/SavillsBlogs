<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // SHOW CREATE FORM
    public function create()
    {
        return view('dashboard.post.create');
    }

    // STORE POST
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'pdf' => 'nullable|mimes:pdf',
        ]);

        $imagePath = null;
        $pdfPath = null;

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('post/images', 'public');
        }

        // PDF UPLOAD
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('post/pdfs', 'public');
        }

        Post::create([
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imagePath,
            'pdf' => $pdfPath,
        ]);

        return redirect()->back()->with('success', 'Post created successfully!');
    }

    public function index()
    {
        $posts = Post::latest()->get();

        $totalPosts = Post::count();
        $totalPdfs = Post::whereNotNull('pdf')->count();

        return view('dashboard.index', compact('posts', 'totalPosts', 'totalPdfs'));
    }

    // edite post
    public function edit($id)
    {
        $post = Post::findOrFail($id);

        // dd($id);
        return view('dashboard.post.edit', compact('post'));
    }

    //  updated here
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'category' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'pdf' => 'nullable|mimes:pdf',
        ]);

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // old delete
            if ($post->image && \Storage::disk('public')->exists($post->image)) {
                \Storage::disk('public')->delete($post->image);
            }

            $post->image = $request->file('image')->store('post/images', 'public');
        }

        // PDF UPDATE
        if ($request->hasFile('pdf')) {

            // old delete
            if ($post->pdf && \Storage::disk('public')->exists($post->pdf)) {
                \Storage::disk('public')->delete($post->pdf);
            }

            $post->pdf = $request->file('pdf')->store('post/pdfs', 'public');
        }

        // UPDATE FIELDS
        $post->title = $request->title;
        $post->category = $request->category;
        $post->description = $request->description;

        $post->save();

        return redirect()->route('dashboard')->with('success', 'Post updated successfully!');
    }

    // delete post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // DELETE IMAGE FROM STORAGE
        if ($post->image && \Storage::disk('public')->exists($post->image)) {
            \Storage::disk('public')->delete($post->image);
        }

        // DELETE PDF FROM STORAGE
        if ($post->pdf && \Storage::disk('public')->exists($post->pdf)) {
            \Storage::disk('public')->delete($post->pdf);
        }

        // DELETE DB RECORD
        $post->delete();

        return redirect()->back()->with('success', 'Post deleted successfully!');
    }

    public function single($id)
    {
        $post = Post::findOrFail($id);

        return view('dashboard.singlepost', compact('post'));
    }

    public function trash()
    {
        $posts = Post::onlyTrashed()->latest()->get();

        return view('dashboard.trash', compact('posts'));
    }
}
